<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/verify_validator.php';
require_once __DIR__ . '/verify.php';

// Verify booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verify_booking = $_POST['verify_booking'];
    
    $error = verifyBookingValidator($pdo, $verify_booking);

    if ($error > 0) {
        redirectWithMessage('reference_error', strval($error), '../../../../verify/index.php');   
    } else {
        $success = verifyBooking($pdo, $verify_booking);

        if ($success === true) {
            redirect('../../../../verify/details.php?ref_num=' . urlencode($verify_booking));
        } else {
            redirectWithMessage('reference_error', 'Booking not found.', '../../../../cashier/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;