<?php

require_once 'middlewares/JsonMiddleware.php';
require_once 'config/database.php';

require_once 'controllers/PatientController.php';
require_once 'controllers/AuthController.php';

$database = new Database();
$db = $database->connect();

$patientController = new PatientController($db);
$authController = new AuthController($db);

$request = $_GET['request'] ?? '';

$request = trim($request, '/');

$requestParts = explode('/', $request);

$resource = $requestParts[0] ?? '';
$id = $requestParts[1] ?? null;

$method = $_SERVER['REQUEST_METHOD'];


// LOGIN ROUTE

if ($resource == 'login') {

    if ($method == 'POST') {

        $authController->login();

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Invalid Request Method"
        ]);
    }

    exit;
}


// AUTH MIDDLEWARE

require_once 'middlewares/AuthMiddleware.php';


// PATIENT ROUTES

if ($resource == 'patients') {

    switch ($method) {

        case 'GET':

            if ($id) {
                $patientController->show($id);
            } else {
                $patientController->index();
            }

            break;

        case 'POST':

            $patientController->store();

            break;

        case 'PUT':

            $patientController->update($id);

            break;

        case 'DELETE':

            $patientController->destroy($id);

            break;

        default:

            echo json_encode([
                "status" => false,
                "message" => "Invalid Request Method"
            ]);
    }

} else {

    echo json_encode([
        "status" => false,
        "message" => "Endpoint Not Found"
    ]);
}
?>