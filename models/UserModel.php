<?php
/**
 * Sistema de Citas Médicas - User Model
 */

class UserModel {
    private $db;
    private $table = "users";

    public function __construct($db) {
        $this->db = $db;
    }

    public function findByUsername($username) {
        $query = "SELECT u.*, r.name as role_name 
                  FROM " . $this->table . " u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.username = :username AND u.active = true";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    public function register($username, $password, $full_name, $role_name = 'patient', $specialty_id = null) {
        // ... (obtener ID del rol existente)
        $role_query = "SELECT id FROM roles WHERE name = :role_name";
        $role_stmt = $this->db->prepare($role_query);
        $role_stmt->bindParam(":role_name", $role_name);
        $role_stmt->execute();
        $role = $role_stmt->fetch();

        if (!$role) return false;

        $query = "INSERT INTO " . $this->table . " 
                  (username, password, full_name, role_id, specialty_id) 
                  VALUES (:username, :password, :full_name, :role_id, :specialty_id)";
        
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":role_id", $role['id']);
        $stmt->bindParam(":specialty_id", $specialty_id, $specialty_id ? PDO::PARAM_INT : PDO::PARAM_NULL);
        
        return $stmt->execute();
    }

    public function updateProfile($user_id, $full_name, $username) {
        // Verificar restricción de 14 días (Skill 17)
        $user = $this->findById($user_id);
        $last_update = strtotime($user['last_profile_update']);
        $days_passed = (time() - $last_update) / (60 * 60 * 24);

        if ($days_passed < 14 && ($user['full_name'] !== $full_name || $user['username'] !== $username)) {
            return ["success" => false, "message" => "Solo puedes cambiar tu nombre cada 14 días. Faltan " . ceil(14 - $days_passed) . " días."];
        }

        $query = "UPDATE " . $this->table . " 
                  SET full_name = :full_name, username = :username, last_profile_update = CURRENT_TIMESTAMP 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":id", $user_id);
        
        return ["success" => $stmt->execute()];
    }

    public function findById($id) {
        $query = "SELECT u.*, r.name as role_name 
                  FROM " . $this->table . " u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function setSecurityQuestion($user_id, $question, $answer) {
        $query = "UPDATE " . $this->table . " 
                  SET security_question = :question, security_answer = :answer 
                  WHERE id = :id";
        
        $hashed_answer = password_hash(strtolower(trim($answer)), PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":question", $question);
        $stmt->bindParam(":answer", $hashed_answer);
        $stmt->bindParam(":id", $user_id);
        
        return $stmt->execute();
    }

    public function verifySecurityAnswer($username, $answer) {
        $user = $this->findByUsername($username);
        if ($user && password_verify(strtolower(trim($answer)), $user['security_answer'])) {
            return $user;
        }
        return false;
    }

    public function updatePassword($user_id, $new_password) {
        $query = "UPDATE " . $this->table . " SET password = :password WHERE id = :id";
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":id", $user_id);
        return $stmt->execute();
    }
}
