<?php
/**
 * Sistema de Citas Médicas - Admin Controller
 */

class AdminController {
    private $db;
    private $specialtyModel;
    private $userModel;
    private $logger;

    public function __construct($db) {
        $this->db = $db;
        $this->specialtyModel = new SpecialtyModel($db);
        $this->userModel = new UserModel($db);
        $this->logger = new ActivityLogger($db);
        
        // Verificar permisos de admin
        if (!Session::isLoggedIn() || !Session::checkRole('admin')) {
            header("Location: /login");
            exit();
        }
    }

    public function dashboard() {
        $today = date('Y-m-d');
        
        // Estadísticas Reales (Skill 1: Dashboards ejecutivos)
        $stats = [
            'total_patients' => $this->db->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
            'today_appointments' => $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = ?"),
            'active_doctors' => $this->db->query("SELECT COUNT(*) FROM doctors")->fetchColumn(),
            'completed_today' => $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = ? AND status = 'completed'")
        ];

        $stats['today_appointments']->execute([$today]);
        $stats['today_appointments'] = $stats['today_appointments']->fetchColumn();

        $stats['completed_today']->execute([$today]);
        $stats['completed_today'] = $stats['completed_today']->fetchColumn();

        include 'views/dashboard.php';
    }

    public function specialties() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            if (isset($_POST['create'])) {
                $name = $_POST['name'] ?? '';
                $desc = $_POST['description'] ?? '';
                $this->specialtyModel->create($name, $desc);
                $this->logger->log(Session::get('user_id'), "Especialidad creada: $name");
            }

            if (isset($_POST['update'])) {
                $id = $_POST['id'] ?? '';
                $name = $_POST['name'] ?? '';
                $desc = $_POST['description'] ?? '';
                $active = isset($_POST['active']);
                $this->specialtyModel->update($id, $name, $desc, $active);
                $this->logger->log(Session::get('user_id'), "Especialidad actualizada: $name");
            }
        }

        $specialties = $this->specialtyModel->getAll();
        include 'views/admin/specialties.php';
    }

    public function users() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Session::validateCSRF($_POST['csrf_token'] ?? '')) {
                die("Error de seguridad");
            }

            if (isset($_POST['create_user'])) {
                $username = $_POST['username'] ?? '';
                $password = $_POST['password'] ?? '';
                $full_name = $_POST['full_name'] ?? '';
                $role_name = $_POST['role_name'] ?? 'patient';
                $specialty_id = !empty($_POST['specialty_id']) ? $_POST['specialty_id'] : null;
                
                if ($this->userModel->register($username, $password, $full_name, $role_name, $specialty_id)) {
                    $this->logger->log(Session::get('user_id'), "Usuario creado: $username ($role_name)");
                    
                    // Si es médico, crear entrada en la tabla 'doctors' (Skill 17: Perfiles)
                    if ($role_name === 'doctor') {
                        $new_user = $this->userModel->findByUsername($username);
                        $stmt = $this->db->prepare("INSERT INTO doctors (user_id, specialty_id) VALUES (:user_id, :spec_id)");
                        $stmt->bindParam(":user_id", $new_user['id']);
                        $stmt->bindParam(":spec_id", $specialty_id);
                        $stmt->execute();
                    }

                    $message = ["type" => "success", "text" => "Usuario creado correctamente."];
                } else {
                    $message = ["type" => "error", "text" => "Error al crear usuario o el nombre ya existe."];
                }
            }
        }

        // Obtener todos los usuarios con sus roles y especialidades
        $query = "SELECT u.*, r.name as role_name, s.name as specialty_name 
                  FROM users u 
                  JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN specialties s ON u.specialty_id = s.id
                  ORDER BY r.name ASC, u.full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll();

        // Obtener roles para el formulario
        $stmt = $this->db->prepare("SELECT name FROM roles");
        $stmt->execute();
        $roles = $stmt->fetchAll();

        // Obtener especialidades para el formulario
        $stmt = $this->db->prepare("SELECT id, name FROM specialties WHERE active = true");
        $stmt->execute();
        $specialties = $stmt->fetchAll();

        include 'views/admin/users.php';
    }
}
