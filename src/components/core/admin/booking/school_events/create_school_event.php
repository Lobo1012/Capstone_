<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/school_event_validate.php';
require_once __DIR__ . '/school_event.php';

// Admin school events handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_event_id = getSchoolEventId($pdo);
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $venue_name = $_POST['venue_name'];
    $date_start = $_POST['date_started'];
    $date_end = $_POST['date_ended'];
    $total_days = $_POST['total_days'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    $duration_hour = $_POST['duration_hour'];
    $prep_time = $_POST['prep_time'];

    // Formatted date and time.
    $date_started = (new DateTime($date_start))->format('Y-m-d');
    $date_ended = (new DateTime($date_end))->format('Y-m-d');
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');

    // Call a fucntion and a session.
    $reference_number = generate_reference_number($pdo);
    $admin = $_SESSION['username'];
    
    $error = schoolEventValidate($pdo, $event_name, $description, $venue_name, $date_started, $date_ended, $start_time, $end_time, $prep_time);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../admin/calendar.php');
    } else {
        $success = createSchoolEvent($pdo, $school_event_id, $event_name, $description, $event_type, $venue_name, $date_started, $date_ended, $start_time, $end_time, $total_days, $duration_hour, $reference_number, $prep_time);
        
        if ($success === true) {
            // Admin notification.
            $notif_type = 'School Event';
            $notif_message = $admin .' '. 'has added a school event. Event name: '. $event_name .'.';
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Admin';
            $message = $admin .' has added a school event. Event name: '. $event_name .'.';
            insertHistory($pdo, $role, $message);

            if($prep_time !== '0'){
                redirectWithMessage('data_success', 'School event is added successfully with '. $prep_time .' hour/s preparation time.', '../../../../../admin/calendar.php');
            } else{
                redirectWithMessage('data_success', 'School event is added successfully with no preparation time.', '../../../../../admin/calendar.php');
            }
            
        } else {
            redirectWithMessage('data_error', 'School event add failed.', '../../../../../admin/calendar.php');
        }
    }  
}

// Close the database connection.
$pdo = null;