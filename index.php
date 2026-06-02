<?php
/**
 * Sistema de Citas Médicas - Router & Core Setup
 */

// Configuración de Sesión Segura (Hardening)
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');
session_name('SISTEMA_CITAS_MEDICAS_SESSID');

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Security Headers
header('X-Frame-Options: DENY'); // Prevent Clickjacking
header('X-Content-Type-Options: nosniff'); // Prevent MIME type sniffing
header('X-XSS-Protection: 1; mode=block'); // Enable XSS filter in browsers
// header('Strict-Transport-Security: max-age=31536000; includeSubDomains'); // Force HTTPS

// Autoload simple
spl_autoload_register(function ($class_name) {
    $paths = ['controllers/', 'models/', 'core/', 'config/'];
    foreach ($paths as $path) {
        $file = __DIR__ . '/' . $path . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Inicializar Base de Datos
$database = new Database();
$db = $database->getConnection();

// Enrutador Básico
$request = $_SERVER['REQUEST_URI'];
// Detectar si estamos en un subdirectorio o en la raíz
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$path = str_replace($script_name, '', $request);
$path = parse_url($path, PHP_URL_PATH);
$path = trim($path, '/');

// Mapa de rutas
switch ($path) {
    case '':
    case 'login':
        $auth = new AuthController($db);
        $auth->login();
        break;
    case 'logout':
        $auth = new AuthController($db);
        $auth->logout();
        break;
    case 'recovery':
        $auth = new AuthController($db);
        $auth->recovery();
        break;
    case 'reset-password':
        $auth = new AuthController($db);
        $auth->resetPassword();
        break;
    case 'reception/dashboard':
        $reception = new ReceptionController($db);
        $reception->dashboard();
        break;
    case 'api/doctor-availability':
        $reception = new ReceptionController($db);
        $reception->getDoctorAvailability();
        break;
    case 'reception/register':
        $reception = new ReceptionController($db);
        $reception->registerPatient();
        break;
    case 'reception/appointments':
        $reception = new ReceptionController($db);
        $reception->appointmentsList();
        break;
    case (preg_match('/^reception\/appointment\/edit\/(.+)$/', $path, $matches) ? true : false):
        $reception = new ReceptionController($db);
        $reception->editAppointment($matches[1]);
        break;
    case (preg_match('/^reception\/check-in\/(.+)$/', $path, $matches) ? true : false):
        $reception = new ReceptionController($db);
        $reception->checkIn($matches[1]);
        break;
    case 'nurse/dashboard':
        $nurse = new NurseController($db);
        $nurse->dashboard();
        break;
    case (preg_match('/^nurse\/triage\/(.+)$/', $path, $matches) ? true : false):
        $nurse = new NurseController($db);
        $nurse->triage($matches[1]);
        break;
    case (preg_match('/^nurse\/treatment\/(.+)$/', $path, $matches) ? true : false):
        $nurse = new NurseController($db);
        $nurse->applyTreatment($matches[1]);
        break;
    case (preg_match('/^reception\/closing\/(.+)$/', $path, $matches) ? true : false):
        $reception = new ReceptionController($db);
        $reception->closing($matches[1]);
        break;
    case 'doctor/dashboard':
        $doctor = new DoctorController($db);
        $doctor->dashboard();
        break;
    case (preg_match('/^doctor\/consultation\/(.+)$/', $path, $matches) ? true : false):
        $doctor = new DoctorController($db);
        $doctor->consultation($matches[1]);
        break;
    case 'dashboard':
        if (!Session::isLoggedIn()) {
            header("Location: login");
            exit();
        }
        $role = Session::get('user_role');
        switch ($role) {
            case 'admin': header("Location: admin/dashboard"); break;
            case 'doctor': header("Location: doctor/dashboard"); break;
            case 'receptionist': header("Location: reception/dashboard"); break;
            case 'nurse': header("Location: nurse/dashboard"); break;
            default: header("Location: login"); break;
        }
        exit();
        break;
    case 'admin/dashboard':
        $admin = new AdminController($db);
        $admin->dashboard();
        break;
    case 'admin/specialties':
        $admin = new AdminController($db);
        $admin->specialties();
        break;
    case 'admin/users':
        $admin = new AdminController($db);
        $admin->users();
        break;
    case 'doctor/dashboard':
    case 'patient/dashboard':
        if (!Session::isLoggedIn()) {
            header("Location: login");
            exit();
        }
        include 'views/dashboard.php';
        break;
    case 'profile':
        $profile = new ProfileController($db);
        $profile->index();
        break;
    default:
        http_response_code(404);
        echo "404 - Página no encontrada: " . htmlspecialchars($path);
        break;
}
