<?php

declare(strict_types=1);

// Verify Booking reference number.
function verifyBooking(object $pdo, string $verify_booking): bool {
    try {
        $get_query = 'SELECT * FROM bookings WHERE book_ref_number = :ref_num;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':ref_num', $verify_booking, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $booking_ref_num = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($booking_ref_num && $booking_ref_num['book_ref_number'] === $verify_booking) {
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
            SELECT bookings.book_ref_number, schedule.*
            FROM bookings
            INNER JOIN schedule
            ON bookings.booking_id = schedule.booking_id
        SQL;
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $booking_data = [];

        while ($booking = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $booking_data[$booking['book_ref_number']] = $booking;
        }

        return $booking_data;
    } catch (Exception $e) {
        throw new Exception('Fetch Booking data failed. Error: ' . $e->getMessage());
    }
}