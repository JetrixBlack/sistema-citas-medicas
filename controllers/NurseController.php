<?php
/**
 * Sistema de Citas Médicas - Nurse Controller (Triage Flow)
 */

class NurseController {
    private $db;
    private $appointmentModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->appointmentModel = new AppointmentModel($db);
        $this->logger = new ActivityLogger($db);
        
        if (!Session::isLoggedIn() || !Session::checkRole('nurse')) {
            header("Location: /login");
            exit();
        }
    }

    public function dashboard() {
        // Citas en espera de triaje o tratamiento filtradas por departamento
        $user_id = Session::get('user_id');
        $u_stmt = $this->db->prepare("SELECT specialty_id FROM users WHERE id = :id");
        $u_stmt->bindParam(":id", $user_id);
        $u_stmt->execute();
        $spec_id = $u_stmt->fetchColumn();

        // Citas en espera usando el modelo
        $appointments = $this->appointmentModel->getNurseDashboardAppointments($spec_id);

        include 'views/nurse/dashboard.php';
    }

    public function triage($id) {
        // Obtener datos de la cita usando el modelo
        $appointment = $this->appointmentModel->findById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            // Capturar datos de triaje avanzados
            $vitals = json_encode([
                'bp_sys' => $_POST['bp_sys'] ?? '',
                'bp_dia' => $_POST['bp_dia'] ?? '',
                'temp' => $_POST['temp'] ?? '',
                'hr' => $_POST['hr'] ?? '',
                'weight' => $_POST['weight'] ?? '',
                'height' => $_POST['height'] ?? '',
                'urgency' => $_POST['urgency_level'] ?? 'green',
                'pain' => $_POST['pain_level'] ?? '0'
            ]);
            
            $symptoms = $_POST['symptoms_json'] ?? '[]';
            $notes = $_POST['triage_notes'] ?? '';
            $pre_diagnosis = $_POST['pre_diagnosis'] ?? '';
            $nurse_id = Session::get('user_id');

            if ($this->appointmentModel->saveTriage($id, $vitals, $symptoms, $notes, $pre_diagnosis, $nurse_id)) {
                $this->logger->log($nurse_id, "Triaje completado para cita $id. Enviado a médico.");
                Session::setFlash('success', 'Triaje guardado y enviado al médico exitosamente.');
                header("Location: /nurse/dashboard");
                exit();
            }
        }

        include 'views/nurse/triage.php';
    }

    public function applyTreatment($id) {
        // Obtener datos de la cita usando el modelo
        $appointment = $this->appointmentModel->findById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            $treatment_notes = $_POST['treatment_notes'] ?? '';

            if ($this->appointmentModel->saveTreatment($id, $treatment_notes)) {
                $this->logger->log(Session::get('user_id'), "Tratamiento aplicado para cita $id. Cita finalizada.");
                Session::setFlash('success', 'Tratamiento registrado y consulta completada.');
                header("Location: /nurse/dashboard");
                exit();
            }
        }

        include 'views/nurse/treatment.php';
    }
}
