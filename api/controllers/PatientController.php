<?php

require_once 'models/Patient.php';
require_once 'helpers/Response.php';

class PatientController {

    private $patient;

    public function __construct($db) {

        $this->patient = new Patient($db);
    }

    // GET All Patients
    public function index() {

        $patients = $this->patient->getAllPatients();

        Response::send(
            true,
            "Patients fetched successfully",
            $patients,
            200
        );
    }

    // GET Single Patient
    public function show($id) {

        $patient = $this->patient->getPatientById($id);

        if($patient) {

            Response::send(
                true,
                "Patient found",
                $patient,
                200
            );

        } else {

            Response::send(
                false,
                "Patient not found",
                [],
                404
            );
        }
    }

 // POST Create Patient
public function store() {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if(
        empty($data['name']) ||
        empty($data['age']) ||
        empty($data['gender']) ||
        empty($data['phone'])
    ) {

        Response::send(
            false,
            "All fields are required",
            [],
            400
        );

        return;
    }

    $created = $this->patient->createPatient($data);

    if($created) {

        $data['id'] = $created;

        Response::send(
            true,
            "Patient created successfully",
            $data,
            200  
        );

    } else {

        Response::send(
            false,
            "Failed to create patient",
            [],
            400
        );
    }
}
    // PUT Update Patient
    public function update($id) {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $patient = $this->patient->getPatientById($id);

        if(!$patient) {

            Response::send(
                false,
                "Patient not found",
                [],
                404
            );

            return;
        }

        $updated = $this->patient->updatePatient($id, $data);

        if($updated) {

            $data['id'] = $id;

            Response::send(
                true,
                "Patient updated successfully",
                $data,
                200
            );

        } else {

            Response::send(
                false,
                "Failed to update patient",
                [],
                400
            );
        }
    }

    // DELETE Patient
    public function destroy($id) {

        $patient = $this->patient->getPatientById($id);

        if(!$patient) {

            Response::send(
                false,
                "Patient not found",
                [],
                404
            );

            return;
        }

        $deleted = $this->patient->deletePatient($id);

        if($deleted) {

            Response::send(
                true,
                "Patient deleted successfully",
                [
                    "id" => $id
                ],
                200
            );

        } else {

            Response::send(
                false,
                "Failed to delete patient",
                [],
                400
            );
        }
    }
}
?>