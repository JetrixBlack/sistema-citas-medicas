<?php
/**
 * Sistema de Citas Médicas - Patient Model (Clinical Records)
 */

class PatientModel {
    private $db;
    private $table = 'patients';

    public function __construct($db) {
        $this->db = $db;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (dni, full_name, birth_date, gender, phone, address) 
                  VALUES (:dni, :full_name, :birth_date, :gender, :phone, :address)
                  RETURNING id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":dni", $data['dni']);
        $stmt->bindParam(":full_name", $data['full_name']);
        $stmt->bindParam(":birth_date", $data['birth_date']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":address", $data['address']);
        
        if ($stmt->execute()) {
            return $stmt->fetchColumn();
        }
        return false;
    }

    public function findByDni($dni) {
        $query = "SELECT * FROM " . $this->table . " WHERE dni = :dni";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":dni", $dni);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY full_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
