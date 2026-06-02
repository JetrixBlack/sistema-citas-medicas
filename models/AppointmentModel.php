<?php
/**
 * Sistema de Citas Médicas - Appointment Model
 * Centraliza la lógica de base de datos para la gestión de citas.
 */

class AppointmentModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getTodayAppointments($today, $spec_id = null) {
        $query = "SELECT a.*, p.full_name as patient_name, p.dni as patient_dni, d_user.full_name as doctor_name, s.name as specialty_name
                  FROM appointments a
                  JOIN patients p ON a.patient_record_id = p.id
                  JOIN doctors d ON a.doctor_id = d.id
                  JOIN users d_user ON d.user_id = d_user.id
                  JOIN specialties s ON d.specialty_id = s.id
                  WHERE DATE(a.appointment_date) = :today AND a.status != 'cancelled'";
        
        if ($spec_id) $query .= " AND d.specialty_id = :spec_id";
        $query .= " ORDER BY a.appointment_date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":today", $today);
        if ($spec_id) $stmt->bindParam(":spec_id", $spec_id);
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDoctorAppointmentsCountForDay($doctor_id, $date) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = :doctor_id AND DATE(appointment_date) = :date AND status != 'cancelled'");
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":date", $date);
        $stmt->execute();
        $res = $stmt->fetch();
        return (int)$res['total'];
    }

    public function createAppointment($patient_record_id, $doctor_id, $appointment_date, $notes = '') {
        $stmt = $this->db->prepare("INSERT INTO appointments (patient_record_id, doctor_id, appointment_date, notes) VALUES (:patient_record_id, :doctor_id, :appointment_date, :notes)");
        $stmt->bindParam(":patient_record_id", $patient_record_id);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":appointment_date", $appointment_date);
        $stmt->bindParam(":notes", $notes);
        return $stmt->execute();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT a.*, p.full_name as patient_name, p.dni as patient_dni, d_user.full_name as doctor_name, s.name as specialty_name
                                   FROM appointments a
                                   JOIN patients p ON a.patient_record_id = p.id
                                   JOIN doctors d ON a.doctor_id = d.id
                                   JOIN users d_user ON d.user_id = d_user.id
                                   JOIN specialties s ON d.specialty_id = s.id
                                   WHERE a.id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updateAppointment($id, $doctor_id, $appointment_date, $notes) {
        $stmt = $this->db->prepare("UPDATE appointments SET doctor_id = :doctor_id, appointment_date = :appointment_date, notes = :notes WHERE id = :id");
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":appointment_date", $appointment_date);
        $stmt->bindParam(":notes", $notes);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE appointments SET status = :status WHERE id = :id");
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function cancelAppointment($id, $reason) {
        $stmt = $this->db->prepare("UPDATE appointments SET status = 'cancelled', cancellation_reason = :reason WHERE id = :id");
        $stmt->bindParam(":reason", $reason);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getNurseDashboardAppointments($spec_id = null) {
        $query = "SELECT a.*, p.full_name as patient_name, d_user.full_name as doctor_name, s.name as specialty_name
                  FROM appointments a
                  JOIN patients p ON a.patient_record_id = p.id
                  JOIN doctors d ON a.doctor_id = d.id
                  JOIN users d_user ON d.user_id = d_user.id
                  JOIN specialties s ON d.specialty_id = s.id
                  WHERE a.status IN ('triage', 'treatment')";
        
        if ($spec_id) {
            $query .= " AND d.specialty_id = :spec_id";
        }

        $query .= " ORDER BY a.check_in_time ASC, a.appointment_date ASC";
        
        $stmt = $this->db->prepare($query);
        if ($spec_id) $stmt->bindParam(":spec_id", $spec_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveTriage($id, $vitals, $symptoms, $notes, $pre_diagnosis, $nurse_id) {
        $stmt = $this->db->prepare("UPDATE appointments SET 
                                     status = 'consultation',
                                     vitals_signs = :vitals,
                                     symptoms_checklist = :symptoms,
                                     triage_notes = :notes,
                                     nurse_pre_diagnosis = :pre_diagnosis,
                                     nurse_id = :nurse_id
                                     WHERE id = :id");
        $stmt->bindParam(":vitals", $vitals);
        $stmt->bindParam(":symptoms", $symptoms);
        $stmt->bindParam(":notes", $notes);
        $stmt->bindParam(":pre_diagnosis", $pre_diagnosis);
        $stmt->bindParam(":nurse_id", $nurse_id);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function saveTreatment($id, $treatment_notes) {
        $stmt = $this->db->prepare("UPDATE appointments SET 
                                     status = 'completed',
                                     notes = CONCAT(notes, '\nTratamiento: ', CAST(:treatment_notes AS TEXT))
                                     WHERE id = :id");
        $stmt->bindParam(":treatment_notes", $treatment_notes);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getDoctorDashboardAppointments($doctor_id) {
        $query = "SELECT a.*, p.full_name as patient_name
                  FROM appointments a
                  JOIN patients p ON a.patient_record_id = p.id
                  WHERE a.status = 'consultation' AND a.doctor_id = :doctor_id
                  ORDER BY a.check_in_time ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveConsultation($id, $diagnosis, $indications, $status) {
        $stmt = $this->db->prepare("UPDATE appointments SET 
                                     status = :status,
                                     doctor_diagnosis = :diagnosis,
                                     doctor_indications = :indications
                                     WHERE id = :id");
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":diagnosis", $diagnosis);
        $stmt->bindParam(":indications", $indications);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}


