<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';
require '../../../../../../vendor/phpqrcode/qrlib.php';

// Create Office booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $office_id = (int)$_SESSION['office_id'];
    $booking_id = getBookingId($pdo);
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $venue_id = getVenueIdbyName($pdo, $venue_name);
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $date_start = $_POST['date_started'];
    $date_end = $_POST['date_ended'];
    $total_days = $_POST['total_days'];
    $time_start = $_POST['start_time'];
    $time_end = $_POST['end_time'];
    $duration_hour = $_POST['duration_hour'];
    $headcount = $_POST['number_of_attendees'];
    $prep_time = $_POST['prep-time'];

    // Formatted date and time.
    $date_started = (new DateTime($date_start))->format('Y-m-d');
    $date_ended = (new DateTime($date_end))->format('Y-m-d');
    $start_time = (new DateTime($time_start))->format('H:i:s');
    $end_time = (new DateTime($time_end))->format('H:i:s');

    // Call functions.
    $role = getRole($pdo, $office_id);
    $reference_number = generate_reference_number($pdo);
    $user = getOfficeName($pdo, $office_id);

    //QRcode Generator
    $path = '../../../../../../src/uploads/qrcodes/';
    $qrIDText = $reference_number .'.png';
    $ecc = 'M';
    $pixel_Size = 10;
    $frame_Size = 10;
	$file = $path . $qrIDText;
	$text  = "$qrIDText";
    
    $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $date_started, $date_ended, $start_time, $end_time, $prep_time);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../office/home.php');
    } else {
        $success = createBookingSchedule($pdo, $office_id, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $date_started, $date_ended, $start_time, $end_time, $role, $headcount, $total_days, $duration_hour, $reference_number, $qrIDText, $prep_time, $venue_id);
        
        if ($success === true) {
            QRcode::png($text, $file, $ecc, $pixel_Size, $frame_Size);
            $cancellBooking = cancelCustomerUnpaidBookings( $pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time, $booking_id);
            
            if ($cancellBooking === true) {
                // Insert admin notification.
                $notif_type = 'Office booking';
                $notif_message = $user. ' ' . 'has created a booking. Event name: '. $event_name .'.';
                insertAdminNotification($pdo, $notif_type, $notif_message);

                // Insert office notification.
                $notif_type = 'Booking';
                $notif_message = 'You successfully scheduled a new booking.';
                insertNotification($pdo, $office_id, $notif_type, $notif_message);

                // History
                $role = 'Office';
                $message = 'Office '. $user .' has created a booking. Event name: '. $event_name .'.';
                insertHistory($pdo, $role, $message);

                if($prep_time === '1'){
                    redirectWithMessage('data_success', 'Your booking is successfully scheduled with 1 hour preparation time.', '../../../../../office/home.php');
                } else{
                    redirectWithMessage('data_success', 'Your booking is successfully scheduled without preparation time.', '../../../../../office/home.php');
                }

            } else {
                redirectWithMessage('data_error', 'Cancel Conflicted Customers Unpaid Bookings Failed.', '../../../../../office/home.php');
            }
        } else {
            redirectWithMessage('data_error', 'Booking failed. Please try again later.', '../../../../../office/home.php');
        }
    }  
}

// Close the database connection.
$pdo = null;