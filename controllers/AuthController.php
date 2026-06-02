<?php
/**
 * Sistema de Citas Médicas - Auth Controller
 */

class AuthController {
    private $db;
    private $userModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new UserModel($db);
        $this->logger = new ActivityLogger($db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $success = '';
            if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
                $success = "Su sesión ha sido cerrada exitosamente.";
            }
            include 'views/auth/login.php';
            return;
        }

        // Validar CSRF
        if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
            die("Error de seguridad: Token CSRF inválido.");
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Rate Limiting (Protección Fuerza Bruta) - Relajado para UAT/Desarrollo Local
        $max_attempts = 50;
        $lockout_time = 5; // 5 segundos en segundos

        $login_attempts = Session::get('login_attempts') ?? 0;
        $last_attempt_time = Session::get('last_attempt_time') ?? 0;

        if ($login_attempts >= $max_attempts) {
            if (time() - $last_attempt_time < $lockout_time) {
                $error = "Cuenta bloqueada temporalmente por demasiados intentos. Intente nuevamente en 15 minutos.";
                $this->logger->log(null, "Intento de acceso denegado por Rate Limiting: $username");
                include 'views/auth/login.php';
                return;
            } else {
                // Resetear intentos si ya pasó el tiempo de bloqueo
                Session::set('login_attempts', 0);
            }
        }

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            // Protección contra Session Fixation
            session_regenerate_id(true);

            // Resetear intentos de login
            Session::set('login_attempts', 0);
            Session::set('last_attempt_time', null);

            // Login exitoso
            Session::set('user_id', $user['id']);
            Session::set('user_role', $user['role_name']);
            Session::set('full_name', $user['full_name']);

            $this->logger->log($user['id'], "Inicio de sesión exitoso");

            // Set successful login flash message (will be shown as a premium toast on dashboard sidebar)
            Session::setFlash('success', 'Sesión iniciada correctamente. ¡Bienvenido, ' . $user['full_name'] . '!');

            // Redirección por rol (Skill 1)
            $this->redirectByRole($user['role_name']);
        } else {
            // Login fallido
            $login_attempts++;
            Session::set('login_attempts', $login_attempts);
            Session::set('last_attempt_time', time());
            
            $this->logger->log(null, "Intento de login fallido para usuario: $username (Intento $login_attempts)");
            
            if ($login_attempts >= $max_attempts) {
                $error = "Demasiados intentos fallidos. Su cuenta ha sido bloqueada temporalmente.";
            } else {
                $error = "Credenciales incorrectas. Intentos restantes: " . ($max_attempts - $login_attempts);
            }
            
            include 'views/auth/login.php';
        }
    }

    public function logout() {
        $user_id = Session::get('user_id');
        if ($user_id) {
            $this->logger->log($user_id, "Cierre de sesión");
        }
        Session::destroy();
        header("Location: login?logout=success");
        exit();
    }

    public function recovery() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');
            
            // Validar CSRF para todas las peticiones POST de recuperación
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                echo json_encode(['success' => false, 'message' => 'Error de seguridad: Token CSRF inválido.']);
                exit();
            }

            $action = $_POST['action'] ?? '';

            switch ($action) {
                case 'verify_user':
                    $username = $_POST['username'] ?? '';
                    if (empty($username)) {
                        echo json_encode(['success' => false, 'message' => 'El nombre de usuario es requerido.']);
                        exit();
                    }
                    
                    $user = $this->userModel->findByUsername($username);
                    if (!$user) {
                        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado.']);
                        exit();
                    }
                    
                    if (empty($user['security_question'])) {
                        echo json_encode([
                            'success' => false, 
                            'message' => 'El usuario existe, pero no tiene configurada una pregunta de seguridad. No se puede modificar la contraseña.'
                        ]);
                        exit();
                    }
                    
                    Session::set('recovery_username', $username);
                    echo json_encode([
                        'success' => true, 
                        'question' => $user['security_question']
                    ]);
                    exit();

                case 'verify_answer':
                    $username = Session::get('recovery_username');
                    if (!$username) {
                        echo json_encode(['success' => false, 'message' => 'Sesión de recuperación inválida o expirada.']);
                        exit();
                    }
                    
                    $answer = $_POST['security_answer'] ?? '';
                    if (empty($answer)) {
                        echo json_encode(['success' => false, 'message' => 'La respuesta es requerida.']);
                        exit();
                    }
                    
                    $user = $this->userModel->verifySecurityAnswer($username, $answer);
                    if ($user) {
                        Session::set('recovery_verified', true);
                        echo json_encode(['success' => true]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Respuesta de seguridad incorrecta.']);
                    }
                    exit();

                case 'reset_password':
                    $username = Session::get('recovery_username');
                    $verified = Session::get('recovery_verified');
                    
                    if (!$username || !$verified) {
                        echo json_encode(['success' => false, 'message' => 'Acción no autorizada o sesión expirada.']);
                        exit();
                    }
                    
                    $new_password = $_POST['new_password'] ?? '';
                    if (strlen($new_password) < 6) {
                        echo json_encode(['success' => false, 'message' => 'La nueva contraseña debe tener al menos 6 caracteres.']);
                        exit();
                    }
                    
                    $user = $this->userModel->findByUsername($username);
                    if ($this->userModel->updatePassword($user['id'], $new_password)) {
                        $this->logger->log($user['id'], "Contraseña restablecida vía pregunta de seguridad");
                        
                        // Limpiar variables de sesión de recuperación
                        Session::set('recovery_username', null);
                        Session::set('recovery_verified', null);
                        
                        echo json_encode(['success' => true]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Error al actualizar la contraseña en el servidor.']);
                    }
                    exit();
                    
                default:
                    echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
                    exit();
            }
        }
        
        include 'views/auth/recovery.php';
    }

    public function resetPassword() {
        header("Location: /recovery");
        exit();
    }

    private function redirectByRole($role) {
        switch ($role) {
            case 'admin':
                header("Location: admin/dashboard");
                break;
            case 'doctor':
                header("Location: doctor/dashboard");
                break;
            case 'receptionist':
                header("Location: reception/dashboard");
                break;
            case 'nurse':
                header("Location: nurse/dashboard");
                break;
            default:
                header("Location: dashboard");
                break;
        }
        exit();
    }
}
