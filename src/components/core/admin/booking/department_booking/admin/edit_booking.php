<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/booking.php';

// Admin edit for department booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $new_venue = $_POST['new_venue'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $event_name = getEventName($pdo, $id);

    $success = updateDepartmentBooking($pdo, $new_venue, $start_date, $end_date, $start_time, $end_time, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Department booking event name: "'. $event_name .'" has been moved by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);
        
        redirectWithMessage('data_success', 'Department booking updated successfully!', '../../../../../../admin/department_book.php');
    } else {
        redirectWithMessage('data_error', 'Department booking update failed', '../../../../../../admin/department_book.php');
    }
}

// Close the database connection.
$pdo = null;