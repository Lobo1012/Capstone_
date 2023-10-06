<?php
session_start();
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../classes/ScheduleValidate.php';
require_once __DIR__ . '/../classes/ScheduleCrud.php';

// Import the classes from their namespace
use Conn\Database;
use Schedule\ScheduleValidate;
use Schedule\ScheduleCrud;

// Function to set a message that store in session and redirect
function redirect($message) {
    $_SESSION['message'] = $message;
    header('Location: ../../../../customers/index.php');
    exit();
}

// Check POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $venue = $_POST['venue'];
    $start_datetime = $_POST['start_datetime'];
    $end_datetime = $_POST['end_datetime'];
            
    // Create new objects
    $database = new Database();
    $validation = new ScheduleValidate($event_name, $description, $venue, $start_datetime, $end_datetime);
    $create = new ScheduleCrud($id, $event_name, $description, $venue, $start_datetime, $end_datetime);

    // Process
    if ($res = $validation->validateSchedule($event_name, $description, $venue, $start_datetime, $end_datetime)) {
        redirect($res);
    } else {
        if (empty($id)) {
            $create->createSchedule($event_name, $description, $venue, $start_datetime, $end_datetime);
            redirect('New schedule is added.');
        }
        $database = null;
    }
}
redirect('');
