<?php
/**
 * Sistema de Citas Médicas - Database Configuration (PostgreSQL)
 * Basado en estándares de "Skills Cerebro" (MVC Premium)
 */

class Database {
    private $host = "localhost";
    private $port = "5432";
    private $db_name = "sistema_citas_medicas_db";
    private $username = "postgres";
    private $password = ""; 
    public $conn;

    public function __construct() {
        $envPath = __DIR__ . '/../.env';
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);
                
                switch ($name) {
                    case 'DB_HOST': $this->host = $value; break;
                    case 'DB_PORT': $this->port = $value; break;
                    case 'DB_NAME': $this->db_name = $value; break;
                    case 'DB_USER': $this->username = $value; break;
                    case 'DB_PASS': $this->password = $value; break;
                }
            }
        }
    }

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Configuración de seguridad y rendimiento
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            // Loguear error de forma segura en producción
            error_log("Connection error: " . $exception->getMessage());
            die("Error de conexión al sistema central. Verifique su configuración en el archivo .env.");
        }

        return $this->conn;
    }
}

