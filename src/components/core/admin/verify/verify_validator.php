<?php

declare(strict_types=1);

// Verify booking reference number validator.
function verifyBookingValidator(object $pdo, string $verify_booking): string {
    if ($error = validatesVerifyInput($verify_booking)) {
        return $error;
    } elseif ($error = validateBookingReferenceNumber($pdo, $verify_booking)) {
        return $error;
    }
    return '';
}

// Validates verify booking input.
function validatesVerifyInput(string $verify_booking): string {
    if (strlen($verify_booking) != 10) {
        return 'Reference number must be 10 digits.';
    } elseif (!preg_match('/^\d{10}$/', $verify_booking)) {
        return 'Reference number can only contain 10 digits.';
    }
    return '';
}

// Validates booking reference number.
function validateBookingReferenceNumber(object $pdo, string $verify_booking): string {
    try {
        $get_query = 'SELECT * FROM bookings WHERE book_ref_number = :ref_num;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':ref_num', $verify_booking, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $booking_ref_num = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking_ref_num) {
                return 'Booking not found.';
            }
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Validate booking reference number failed. Error: ' . $e->getMessage());
    }
}