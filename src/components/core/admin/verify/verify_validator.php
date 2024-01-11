<?php

declare(strict_types=1);

// Verify booking reference number validator.
function verifyBookingValidator(object $pdo, string $qr_code): string {
    if ($error = validateBookingReferenceNumber($pdo, $qr_code)) {
        return $error;
    }
    return '';
}

// Validates booking reference number.
function validateBookingReferenceNumber(object $pdo, string $qr_code): string {
    try {
        $get_query = 'SELECT * FROM bookings WHERE qr_code = :qr_code;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':qr_code', $qr_code, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $booking_qr_code = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking_qr_code) {
                return 'Booking not found.';
            }
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Validate booking reference number failed. Error: ' . $e->getMessage());
    }
}