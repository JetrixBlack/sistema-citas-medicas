<?php
/**
 * Sistema de Citas Médicas - Instalador de Base de Datos
 * Ejecuta este script para crear las tablas y datos semilla desde cero.
 */

require_once 'config/Database.php';

echo "Iniciando instalación de Sistema de Citas Médicas...\n";
echo "====================================\n";

try {
    $db = (new Database())->getConnection();
    
    $schemaPath = __DIR__ . '/database/schema.sql';
    
    if (!file_exists($schemaPath)) {
        die("Error: No se encontró el archivo schema.sql en " . $schemaPath . "\n");
    }

    $sql = file_get_contents($schemaPath);
    
    echo "Ejecutando schema.sql...\n";
    
    // Ejecutar todo el SQL
    $db->exec($sql);
    
    echo "✅ Instalación completada con éxito.\n";
    echo "====================================\n";
    echo "Usuarios creados por defecto (contraseña: 123456):\n";
    echo "- admin (Admin General)\n";
    echo "- reception (Recepción)\n";
    echo "- nurse (Enfermería)\n";
    echo "- doctor (Médico)\n";
    echo "\n";
    echo "¡Listo para usar! Ya puedes borrar este archivo install.php si estás en producción.\n";

} catch (PDOException $e) {
    echo "❌ Error durante la instalación:\n";
    echo $e->getMessage() . "\n";
}
