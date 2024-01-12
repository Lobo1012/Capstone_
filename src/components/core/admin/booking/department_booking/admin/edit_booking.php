<?php

require_once __DIR__ . '/../../../../../../database/conn.php';
require_once __DIR__ . '/../../../../functions/admin_session.php';
require_once __DIR__ . '/../../../../functions/redirect.php';
require_once __DIR__ . '/../../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Admin edit for department booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $department_id = $_POST['department_id'];
    $new_venue = $_POST['new_venue'];
    $date_start = $_POST['start_date'];
    $date_end = $_POST['end_date'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    $total_days = $_POST['total_days'];
    $duration_hour = $_POST['duration_hour'];
    $event_name = getEventName($pdo, $id);

    $start_date = (new DateTime($date_start))->format('Y-m-d');
    $end_date = (new DateTime($date_end))->format('Y-m-d');
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');

    $email = getDepartmentEmail($pdo, $department_id);
    $user = getDepartmentName($pdo, $department_id);

    $formattedStartDate = (new DateTime($start_date))->format('F j, Y');
    $formattedEndDate = (new DateTime($end_date))->format('F j, Y');
    $formattedStartTime = (new DateTime($start_time))->format('h:i A');
    $formattedEndTime = (new DateTime($end_time))->format('h:i A');

    $error = bookingScheduleValidate($pdo, $id, $new_venue, $start_date, $end_date, $start_time, $end_time);
    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../../admin/department_book.php');
    } else {
        $success = updateDepartmentBooking($pdo, $new_venue, $start_date, $end_date, $start_time, $end_time, $id, $total_days, $duration_hour);

        if ($success === true) {

            include '../../../../mail/sendRescheduledNotice.php';

            // History
            $role = 'Admin';
            $message = 'Department booking event name: "'. $event_name .'" has been moved by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);
            
            redirectWithMessage('data_success', 'Department booking updated successfully!', '../../../../../../admin/department_book.php');
        } else {
            redirectWithMessage('data_error', 'Department booking update failed', '../../../../../../admin/department_book.php');
        }
    }
}

// Close the database connection.
$pdo = null;