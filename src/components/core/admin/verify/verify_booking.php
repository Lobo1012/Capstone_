<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/verify_validator.php';
require_once __DIR__ . '/verify.php';

// Verify booking handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qr_code = $_POST['text'];
    
    $error = verifyBookingValidator($pdo, $qr_code);

    if ($error > 0) {
        redirectWithMessage('reference_error', strval($error), '../../../../verify/index.php');   
    } else {
        $success = verifyBooking($pdo, $qr_code);

        if ($success === true) {
            redirect('../../../../verify/details.php?qr_code='. urlencode($qr_code));
        } else {
            redirectWithMessage('reference_error', 'Booking not found.', '../../../../cashier/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;