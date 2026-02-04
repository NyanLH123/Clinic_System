<?php
namespace App\Controllers;

use App\Models\Appointment;
use App\Helpers\Security;

class AppointmentController {
    
    public function index() {
        $appointmentModel = new Appointment();
        $appointments = $appointmentModel->getAll();
        require_once '../views/list.php';
    }

    public function create() {
        $csrf_token = Security::generateCsrfToken();
        require_once '../views/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrfToken($_POST['csrf_token'] ?? '');

            $name = Security::clean($_POST['patient_name']);
            $date = Security::clean($_POST['appointment_date']);
            $reason = Security::clean($_POST['reason']);

            if (empty($name) || empty($date)) {
                die("Name and Date are required.");
            }

            $appointmentModel = new Appointment();
            $appointmentModel->create($name, $date, $reason);

            header('Location: index.php?action=list');
            exit;
        }
    }
}