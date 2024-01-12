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
    $customer_id = (int)$_POST['customer_id'];
    $new_venue = $_POST['new_venue'];
    $date_start = $_POST['date_started'];
    $date_end = $_POST['date_ended'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    $total_days = $_POST['total_days'];
    $duration_hour = $_POST['duration_hour'];
    $venue_price = $_POST['venue_price'];
    $total_price = $_POST['total_price'];
    $event_name = getEventName($pdo, $id);

    $start_date = (new DateTime($date_start))->format('Y-m-d');
    $end_date = (new DateTime($date_end))->format('Y-m-d');
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');

    $email = getCustomerEmail($pdo, $customer_id);
    $user = getCustomerName($pdo, $customer_id);

    $formattedStartDate = (new DateTime($start_date))->format('F j, Y');
    $formattedEndDate = (new DateTime($end_date))->format('F j, Y');
    $formattedStartTime = (new DateTime($start_time))->format('h:i A');
    $formattedEndTime = (new DateTime($end_time))->format('h:i A');

    $error = bookingScheduleValidate($pdo, $id, $new_venue, $start_date, $end_date, $start_time, $end_time);
    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../../admin/customer-scheduled-bookings.php');
    } else {
        $success = updateCustomerBooking($pdo, $new_venue, $start_date, $end_date, $start_time, $end_time, $id, $total_days, $duration_hour, $venue_price, $total_price);

        if ($success === true) {

            include '../../../../mail/sendRescheduledNotice.php';

            // History
            $role = 'Admin';
            $message = 'Customer booking event name: "'. $event_name .'" has been moved by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);
            
            redirectWithMessage('data_success', 'Customer booking event name: "'. $event_name .'" schedule updated successfully!', '../../../../../../admin/customer-scheduled-bookings.php');
        } else {
            redirectWithMessage('data_error', 'Customer booking update failed', '../../../../../../admin/customer-scheduled-bookings.php');
        }
    }
}

// Close the database connection.
$pdo = null;