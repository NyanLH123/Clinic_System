<?php
namespace App\Models;

use App\Config\Database;

class Appointment {
    private $conn;
    private $table = 'appointments';

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAll() {
        // PERFORMANCE: Select specific columns only
        $query = "SELECT id, patient_name, appointment_date, reason 
                  FROM " . $this->table . " 
                  ORDER BY appointment_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($name, $date, $reason) {
        $query = "INSERT INTO " . $this->table . " (patient_name, appointment_date, reason) 
                  VALUES (:name, :date, :reason)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':reason', $reason);

        return $stmt->execute();
    }
}