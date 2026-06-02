<?php
/**
 * Sistema de Citas Médicas - Profile Controller
 */

class ProfileController {
    private $db;
    private $userModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new UserModel($db);
        $this->logger = new ActivityLogger($db);
    }

    public function index() {
        if (!Session::isLoggedIn()) {
            header("Location: /login");
            exit();
        }

        $user_id = Session::get('user_id');
        $user = $this->userModel->findById($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            if (isset($_POST['update_profile'])) {
                $full_name = $_POST['full_name'] ?? '';
                $username = $_POST['username'] ?? '';
                
                $result = $this->userModel->updateProfile($user_id, $full_name, $username);
                if ($result['success']) {
                    Session::set('full_name', $full_name);
                    $this->logger->log($user_id, "Perfil actualizado");
                    $message = ["type" => "success", "text" => "Perfil actualizado correctamente."];
                } else {
                    $message = ["type" => "error", "text" => $result['message']];
                }
            }

            if (isset($_POST['update_security'])) {
                $question = $_POST['security_question'] ?? '';
                $answer = $_POST['security_answer'] ?? '';
                
                if ($this->userModel->setSecurityQuestion($user_id, $question, $answer)) {
                    $this->logger->log($user_id, "Pregunta de seguridad actualizada");
                    $message = ["type" => "success", "text" => "Pregunta de seguridad configurada."];
                }
            }
            
            // Recargar datos del usuario tras actualización
            $user = $this->userModel->findById($user_id);
        }

        include 'views/profile.php';
    }
}
