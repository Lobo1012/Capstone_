<?php

$database = [
    'db_host' => 'localhost',
    'db_name' => 'event_booking',
    'db_user' => 'root',
    'db_pass' => ''
];

try {
    $dsn = "mysql:host={$database['db_host']};dbname={$database['db_name']}";
    $pdo = new PDO($dsn, $database['db_user'], $database['db_pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    function cancelBooking($pdo, $bookingId) {
        try {
            // Update booking status
            $sql = "UPDATE bookings SET status = 'cancelled' , paymentStatus = 'failed' WHERE booking_id = :bookingId";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);
            $stmt->execute();

            // Update schedule status (assuming a table named 'schedule' and a 'booking_id' column)
            $sql = "UPDATE schedule SET status = 'cancelled' WHERE booking_id = :bookingId";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);
            $stmt->execute();

            // Send cancellation notifications (implement your notification logic here)
            // sendCancellationNotification($bookingId);

            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error cancelling booking: " . $e->getMessage());
        }
    }

    // Function to check for unpaid bookings and cancel them
    function checkUnpaidBookings($pdo) {
        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $currentTimestamp = $date_time->format('Y-m-d H:i:s');

        $sql = "SELECT booking_id FROM bookings WHERE paymentStatus = 'pending' AND CONCAT(start_date, ' ', start_time) < :currentTimestamp - INTERVAL 30 MINUTE";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':currentTimestamp', $currentTimestamp, PDO::PARAM_STR);
        $stmt->execute();

        $unpaidBookings = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($unpaidBookings as $bookingId) {
            cancelBooking($pdo, $bookingId);
        }
    }

    // Run the check and send a response back to the JavaScript
    checkUnpaidBookings($pdo);
    echo "Cancellation check completed."; // Optional message for JavaScript
} catch (PDOException $e) {
    error_log("PDO Connection error: " . $e->getMessage());
} finally {
    // Close the database connection.
    $pdo = null;
}
?>
