<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/schedule_validate.php';
require_once __DIR__ . '/booking.php';

// Customer payment menthod handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_SESSION['customer_id'];
    $booking_id = (int)$_POST['booking_id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $event_started = $_POST['event_start'];
    $event_ended = $_POST['event_end'];
    $booked_by = $_POST['book_by'];
    $role = $_POST['role'];
    $payment_option = $_POST['payment_option'];
    $reference_number = $_POST['reference_number'];
    $screenshot = $_FILES['screenshot'];
    
    if ($payment_option === 'GCash') {
        $error = bookingOnlineValidate($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended, $reference_number);

        if ($error > 0) {
            redirectWithMessage('data_error', strval($error), '../../../../../customer/booking.php');
        } else {

            $upload_folder = '../../../../../uploads/g-screenshot';
            // Check for upload errors:
            if ($screenshot['error'] !== UPLOAD_ERR_OK) {
                switch ($screenshot['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                        $error_message = 'File size exceeds the maximum allowed size.';
                        break;
                    case UPLOAD_ERR_FORM_SIZE:
                        $error_message = 'File size exceeds the maximum allowed size for the form.';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $error_message = 'The file was only partially uploaded.';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $error_message = 'No file was uploaded.';
                        break;
                    case UPLOAD_ERR_NO_TMP_DIR:
                        $error_message = 'Missing temporary folder.';
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $error_message = 'Failed to write file to disk.';
                        break;
                    case UPLOAD_ERR_EXTENSION:
                        $error_message = 'File upload stopped by extension.';
                        break;
                    default:
                        $error_message = 'Unknown upload error.';
                }
                redirectWithMessage('data_error', $error_message, '../../../../../customer/booking.php');
            }
            $uploaded_file = $screenshot['tmp_name']; // Assuming the screenshot is uploaded via a form
            $screenshot_filename = $screenshot['name'];
            $screenshot_destination = $upload_folder . '/' . $screenshot_filename;

            if (move_uploaded_file($uploaded_file, $screenshot_destination)) {
                $success = createBookingOnline($pdo, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $booked_by, $role, $payment_option);
                $paymentGCash = insertGCashPayment($pdo, $customer_id, $booking_id, $reference_number, $screenshot_filename);
                
                if (($success === true) && ($paymentGCash === true)) {

                    $notification_type = "You've selected GCash payment.";
                    $notification_message = "Your GCash payment is now proccessing. Please wait for confirmation.";
                    insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                    $user = getCustomerName($pdo, $customer_id);
                    // Insert admin notification into the database
                    $notif_type = "customer booking";
                    $notif_message = $user. ' ' . "Selected GCash payment for his/her booking.";
                    insertAdminNotification($pdo, $notif_type, $notif_message);
                    
                    $notification_type = "customer payment";
                    $notification_message = $user. ' ' . "Selected GCash payment for his/her booking.";
                    insertCashierNotification($pdo, $notification_type, $notification_message);

                    // History
                    $role = 'Customer';
                    $message = 'Customer '. $user .' selected GCash payment for their booking.';
                    insertHistory($pdo, $role, $message);

                    redirectWithMessage('data_success', 'Your GCash payment is now proccessing. Please wait for confirmation.', '../../../../../customer/booking.php');
                } else {
                    redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../customer/booking.php');
                }
            } else {
                // Logging for debugging:
                error_log("File upload failed: " . $_FILES['screenshot']['error']);
                redirectWithMessage('data_error', 'Upload invalid. Please try again later or contact us for assistance.', '../../../../../customer/booking.php');
            }
        }
    } else if ($payment_option === 'Pay Later') {
        $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

        if ($error > 0) {
            redirectWithMessage('data_error', strval($error), '../../../../../customer/booking.php');
        } else {
            $success = payLaterBookingSchedule($pdo, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $booked_by, $role, $payment_option );
            
            if ($success === true) {
                $notification_type = "You've selected Pay Later payment."; // Updated notification type
                $notification_message = "Due to cashier unavailability, please make your payment later directly to IGP Head at the time of your reservation. 
                                        Please contact & inform IGP Head so we can schedule your booking officially."; // Updated message
                insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                $user = getCustomerName($pdo, $customer_id);
                // Insert admin notification into the database
                $notif_type = "customer booking";
                $notif_message = $user. ' ' . "Selected Pay Later payment for his/her booking.";
                insertAdminNotification($pdo, $notif_type, $notif_message);

                $notification_type = "customer payment";
                $notification_message = $user. ' ' . "Selected Pay Later payment for his/her booking.";
                insertCashierNotification($pdo, $notification_type, $notification_message);

                // History
                $role = 'Customer';
                $message = 'Customer '. $user .' has selected Pay Later payment for their booking.';
                insertHistory($pdo, $role, $message);
                
                redirectWithMessage('data_success', 'You selected Pay Later payment. Please make your payment directly to IGP Head at the time of your reservation. ', '../../../../../customer/booking.php');
            } else {
                redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../customer/booking.php');
            }
        }
    } else {
        $error = bookingScheduleValidate($pdo, $event_name, $organization, $description, $venue_name, $event_started, $event_ended);

        if ($error > 0) {
            redirectWithMessage('data_error', strval($error), '../../../../../customer/booking.php');
        } else {
            $success = createBookingSchedule($pdo, $booking_id, $event_name, $organization, $description, $event_type, $venue_name, $event_started, $event_ended, $booked_by, $role, $payment_option );
            
            if ($success === true) {
                $notification_type = "You've selected walk-in payment.";
                $notification_message = "Please download the payment slip located on the 'My Bookings' page and proceed to the cashier to pay the exact amount.";
                insertNotification($pdo, $customer_id, $notification_type, $notification_message);

                $user = getCustomerName($pdo, $customer_id);
                // Insert admin notification into the database
                $notif_type = "customer booking";
                $notif_message = $user. ' ' . "Selected walk-in payment for his/her booking.";
                insertAdminNotification($pdo, $notif_type, $notif_message);

                $notification_type = "customer payment";
                $notification_message = $user. ' ' . "Selected walk-in payment for his/her booking.";
                insertCashierNotification($pdo, $notification_type, $notification_message);

                // History
                $role = 'Customer';
                $message = 'Customer '. $user .' has selected walk-in payment for their booking.';
                insertHistory($pdo, $role, $message);
                
                redirectWithMessage('data_success', 'You selected walk-in payment. Please download the payment slip and go to the cashier and pay the exact amount.', '../../../../../customer/booking.php');
            } else {
                redirectWithMessage('data_error', 'We were unable to schedule your booking. Please try again later or contact us for assistance.', '../../../../../customer/booking.php');
            }
        }
    }
}

// Close the database connection.
$pdo = null;