<?php

class Patient {

    private $conn;
    private $table = "patients";

    public function __construct($db) {

        $this->conn = $db;
    }

    // Get All Patients
    public function getAllPatients() {

        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";

        $result = $this->conn->query($sql);

        $patients = [];

        while($row = $result->fetch_assoc()) {

            $patients[] = $row;
        }

        return $patients;
    }

    // Get Patient By ID
    public function getPatientById($id) {

        $sql = "SELECT * FROM {$this->table} WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    
  // Create Patient
public function createPatient($data) {

    $sql = "INSERT INTO {$this->table}
            (name, age, gender, phone)
            VALUES (?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "siss",
        $data['name'],
        $data['age'],
        $data['gender'],
        $data['phone']
    );

    $stmt->execute();

    // Return the new patient ID
    return $this->conn->insert_id;
}
    // Update Patient
    public function updatePatient($id, $data) {

        $sql = "UPDATE {$this->table}
                SET name = ?, age = ?, gender = ?, phone = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sissi",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone'],
            $id
        );

        return $stmt->execute();
    }

    // Delete Patient
    public function deletePatient($id) {

        $sql = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}