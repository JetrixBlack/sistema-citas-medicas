<?php
/**
 * Script de inicialización de usuario Admin
 */
require_once 'config/database.php';
require_once 'models/UserModel.php';

$database = new Database();
$db = $database->getConnection();

$userModel = new UserModel($db);

$username = 'admin';
$password = 'admin123';
$full_name = 'Administrador Sistema';

if ($userModel->findByUsername($username)) {
    echo "El usuario admin ya existe.\n";
} else {
    if ($userModel->register($username, $password, $full_name, 'admin')) {
        echo "Usuario admin creado exitosamente.\n";
        echo "Usuario: $username\n";
        echo "Clave: $password\n";
    } else {
        echo "Error al crear el usuario admin.\n";
    }
}
