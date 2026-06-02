<?php
/**
 * Sistema de Citas Médicas - Reception Controller (High Speed Workflow)
 */

class ReceptionController {
    private $db;
    private $patientModel;
    private $appointmentModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->patientModel = new PatientModel($db);
        $this->appointmentModel = new AppointmentModel($db);
        $this->logger = new ActivityLogger($db);
        
        if (!Session::isLoggedIn() || !Session::checkRole('receptionist')) {
            header("Location: /login");
            exit();
        }
    }

    public function dashboard() {
        $today = date('Y-m-d');
        $user_id = Session::get('user_id');
        
        // Obtener especialidad del recepcionista
        $u_stmt = $this->db->prepare("SELECT u.specialty_id, s.name as specialty_name 
                                     FROM users u 
                                     LEFT JOIN specialties s ON u.specialty_id = s.id 
                                     WHERE u.id = :id");
        $u_stmt->bindParam(":id", $user_id);
        $u_stmt->execute();
        $user_info = $u_stmt->fetch();
        $spec_id = $user_info['specialty_id'];

        // Citas del día filtradas por departamento usando el modelo
        $appointments = $this->appointmentModel->getTodayAppointments($today, $spec_id);

        include 'views/reception/dashboard.php';
    }

    public function appointmentsList() {
        // En lugar de una query directa, usamos el modelo (lista general)
        $stmt = $this->db->prepare("SELECT a.*, p.full_name as patient_name, p.dni as patient_dni, d_user.full_name as doctor_name, s.name as specialty_name
                                   FROM appointments a
                                   JOIN patients p ON a.patient_record_id = p.id
                                   JOIN doctors d ON a.doctor_id = d.id
                                   JOIN users d_user ON d.user_id = d_user.id
                                   JOIN specialties s ON d.specialty_id = s.id
                                   ORDER BY a.appointment_date DESC, a.check_in_time DESC");
        $stmt->execute();
        $appointments = $stmt->fetchAll();

        include 'views/reception/appointments.php';
    }

    public function editAppointment($id) {
        // Obtener la cita actual desde el modelo
        $appointment = $this->appointmentModel->findById($id);

        if (!$appointment) {
            Session::setFlash('error', 'Cita no encontrada.');
            header("Location: /reception/appointments");
            exit();
        }

        // Regla de Negocio: Solo se pueden editar citas en estado "scheduled" (Agendadas)
        if ($appointment['status'] !== 'scheduled') {
            Session::setFlash('error', 'Esta cita ya no se puede modificar porque está en curso.');
            header("Location: /reception/appointments");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            $new_doctor_id = $_POST['doctor_id'];
            $new_date = $_POST['appointment_date'];
            $new_status = $_POST['status'];

            // Solo validar límite si se cambia el doctor o la fecha y el estado NO es cancelado
            if ($new_status !== 'cancelled' && ($new_doctor_id != $appointment['doctor_id'] || substr($new_date, 0, 10) != substr($appointment['appointment_date'], 0, 10))) {
                $current_count = $this->appointmentModel->getDoctorAppointmentsCountForDay($new_doctor_id, substr($new_date, 0, 10));

                if ($current_count >= 10) {
                    $error = "El médico seleccionado ya ha alcanzado el límite máximo de 10 pacientes para el día indicado.";
                }
            }

            if (!isset($error)) {
                $full_date = (strlen($new_date) == 10) ? $new_date . " 08:00:00" : $new_date;
                
                if ($new_status === 'cancelled') {
                    $success = $this->appointmentModel->cancelAppointment($id, 'Cancelado en recepción');
                } else {
                    $success = $this->appointmentModel->updateAppointment($id, $new_doctor_id, $full_date, $appointment['notes']);
                    $this->appointmentModel->updateStatus($id, $new_status);
                }

                if ($success) {
                    $this->logger->log(Session::get('user_id'), "Cita $id modificada. Estado: $new_status");
                    Session::setFlash('success', 'Cita actualizada exitosamente.');
                    header("Location: /reception/appointments");
                    exit();
                } else {
                    $error = "Error al actualizar la cita.";
                }
            }
        }

        // Obtener lista de doctores para el select
        $stmt_docs = $this->db->prepare("SELECT d.id, u.full_name, s.name as specialty 
                                    FROM doctors d 
                                    JOIN users u ON d.user_id = u.id 
                                    JOIN specialties s ON d.specialty_id = s.id");
        $stmt_docs->execute();
        $doctors = $stmt_docs->fetchAll();

        include 'views/reception/edit_appointment.php';
    }

    public function getDoctorAvailability() {
        header('Content-Type: application/json');
        $doctor_id = $_GET['doctor_id'] ?? null;
        
        if (!$doctor_id) {
            echo json_encode(['error' => 'Doctor ID is required']);
            return;
        }

        // Consultar fechas con 10 o más citas para el doctor seleccionado
        // a partir de hoy.
        $query = "SELECT DATE(appointment_date) as full_date, COUNT(*) as current_appointments
                  FROM appointments 
                  WHERE doctor_id = :doctor_id 
                  AND status != 'cancelled' 
                  AND DATE(appointment_date) >= CURRENT_DATE
                  GROUP BY DATE(appointment_date)
                  HAVING COUNT(*) >= 10";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->execute();
        $full_dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

        echo json_encode(['full_dates' => $full_dates]);
    }

    public function registerPatient() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            $dni = $_POST['dni'] ?? '';
            $patient = $this->patientModel->findByDni($dni);

            if (!$patient) {
                $patient_id = $this->patientModel->create([
                    'dni' => $dni,
                    'full_name' => $_POST['full_name'],
                    'birth_date' => $_POST['birth_date'],
                    'gender' => $_POST['gender'],
                    'phone' => $_POST['phone'] ?? '',
                    'address' => $_POST['address'] ?? ''
                ]);
            } else {
                $patient_id = $patient['id'];
            }

            if ($patient_id) {
                // Crear cita inmediatamente si se selecciona médico
                if (!empty($_POST['doctor_id']) && !empty($_POST['appointment_date'])) {
                    $doctor_id = $_POST['doctor_id'];
                    $date = $_POST['appointment_date'];
                    
                    // VALIDACIÓN DE LÍMITE USANDO EL MODELO
                    $current_count = $this->appointmentModel->getDoctorAppointmentsCountForDay($doctor_id, $date);

                    if ($current_count >= 10) {
                        $error = "El médico seleccionado ya ha alcanzado el límite máximo de 10 pacientes para el día indicado.";
                        $stmt = $this->db->prepare("SELECT d.id, u.full_name, s.name as specialty 
                                                    FROM doctors d 
                                                    JOIN users u ON d.user_id = u.id 
                                                    JOIN specialties s ON d.specialty_id = s.id");
                        $stmt->execute();
                        $doctors = $stmt->fetchAll();
                        include 'views/reception/register_patient.php';
                        return;
                    }

                    $full_date = $date . " 08:00:00";
                    $this->appointmentModel->createAppointment($patient_id, $doctor_id, $full_date);
                }
                
                Session::setFlash('success', 'Paciente registrado y cita agendada con éxito.');
                header("Location: /reception/dashboard");
                exit();
            }
        }

        // Obtener médicos disponibles
        $stmt = $this->db->prepare("SELECT d.id, u.full_name, s.name as specialty 
                                    FROM doctors d 
                                    JOIN users u ON d.user_id = u.id 
                                    JOIN specialties s ON d.specialty_id = s.id");
        $stmt->execute();
        $doctors = $stmt->fetchAll();

        include 'views/reception/register_patient.php';
    }

    public function checkIn($id) {
        $this->appointmentModel->updateStatus($id, 'triage');
        $stmt = $this->db->prepare("UPDATE appointments SET check_in_time = CURRENT_TIMESTAMP WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        Session::setFlash('success', 'El paciente ha sido ingresado a sala de espera para Triaje.');
        header("Location: /reception/dashboard");
    }

    public function closing($id) {
        $query = "SELECT a.*, p.full_name as patient_name, d_user.full_name as doctor_name 
                  FROM appointments a 
                  JOIN patients p ON a.patient_record_id = p.id
                  JOIN doctors d ON a.doctor_id = d.id
                  JOIN users d_user ON d.user_id = d_user.id
                  WHERE a.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $appointment = $stmt->fetch();

        include 'views/reception/closing.php';
    }
}
