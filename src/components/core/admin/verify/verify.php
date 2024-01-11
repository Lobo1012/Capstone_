<?php

declare(strict_types=1);

// Verify Booking reference number.
function verifyBooking(object $pdo, string $qr_code): bool {
    try {
        $get_query = 'SELECT * FROM bookings WHERE qr_code = :qr_code;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':qr_code', $qr_code, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $booking_qr_code = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($booking_qr_code && $booking_qr_code['qr_code'] === $qr_code) {
                return true;
            }
            return false;
        }
    } catch (Exception $e) {
        throw new Exception('Verify booking reference number failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with booking reference number as key.
function fetchBookingData(object $pdo): array {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.qr_code, schedule.*
            FROM bookings
            INNER JOIN schedule
            ON bookings.booking_id = schedule.booking_id
        SQL;
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $booking_data = [];

        while ($booking = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $booking_data[$booking['qr_code']] = $booking;
        }

        return $booking_data;
    } catch (Exception $e) {
        throw new Exception('Fetch Booking data failed. Error: ' . $e->getMessage());
    }
}