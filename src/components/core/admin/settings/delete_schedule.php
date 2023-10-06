<?php
session_start();
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../classes/ScheduleCrud.php';

// Import the classes from their namespace to create new object.
use Conn\Database;
use Schedule\ScheduleCrud;

// ID get request
if (isset($_GET['id'])) {
    $id = $_GET['id'];
        
    $pdo = new Database();
    $schedule_crud = new ScheduleCrud($id, '', '', '', '', '');
    
    // Delete a shedule
    if ($schedule_crud->deleteSchedule()) {
        $_SESSION['message'] = 'A Schedule is deleted.';
        header('Location: ../../../../admin/calendar.php');
        exit();
    }
    $pdo = null;
}
header('Location: ../../../../admin/calendar.php');
exit();