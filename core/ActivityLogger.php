<?php
/**
 * Sistema de Citas Médicas - Activity Logger
 * Registro de auditoría según Skill 17
 */

class ActivityLogger {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function log($user_id, $action) {
        try {
            $query = "INSERT INTO activity_log (user_id, action, ip_address, user_agent) 
                      VALUES (:user_id, :action, :ip_address, :user_agent)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":action", $action);
            
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
            
            $stmt->bindParam(":ip_address", $ip);
            $stmt->bindParam(":user_agent", $ua);
            
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Logging error: " . $e->getMessage());
            return false;
        }
    }
}
