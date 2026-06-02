<?php
/**
 * Sistema de Citas Médicas - Doctor Controller (Clinical Flow)
 */

class DoctorController {
    private $db;
    private $appointmentModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->appointmentModel = new AppointmentModel($db);
        $this->logger = new ActivityLogger($db);
        
        if (!Session::isLoggedIn() || !Session::checkRole('doctor')) {
            header("Location: /login");
            exit();
        }
    }

    public function dashboard() {
        // Obtener el ID del médico vinculado al usuario actual
        $user_id = Session::get('user_id');
        $stmt = $this->db->prepare("SELECT id FROM doctors WHERE user_id = :user_id");
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $doctor = $stmt->fetch();

        if (!$doctor) {
            die("Error: No tienes un perfil de médico configurado.");
        }

        // Citas en espera de consulta usando el modelo
        $appointments = $this->appointmentModel->getDoctorDashboardAppointments($doctor['id']);

        include 'views/doctor/dashboard.php';
    }

    public function consultation($id) {
        // Obtener datos de la cita usando el modelo
        $appointment = $this->appointmentModel->findById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            $diagnosis = $_POST['doctor_diagnosis'] ?? '';
            $indications = $_POST['doctor_indications'] ?? '';
            
            // Si el médico indica tratamiento inmediato, vuelve a enfermería
            $next_status = isset($_POST['require_treatment']) ? 'treatment' : 'completed';

            if ($this->appointmentModel->saveConsultation($id, $diagnosis, $indications, $next_status)) {
                $this->logger->log(Session::get('user_id'), "Consulta finalizada para cita $id. Estado: $next_status");
                
                $msg = ($next_status === 'treatment') ? 'Consulta finalizada. Paciente remitido a enfermería para tratamiento.' : 'Consulta completada con éxito.';
                Session::setFlash('success', $msg);
                
                header("Location: /doctor/dashboard");
                exit();
            }
        }

        // Decodificar datos de triaje para la vista
        $vitals = json_decode($appointment['vitals_signs'] ?? '{}', true);
        $symptoms = json_decode($appointment['symptoms_checklist'] ?? '[]', true);

        include 'views/doctor/consultation.php';
    }
}

