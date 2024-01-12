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


    function cancelBooking($pdo, $bookingId, $customerId) {
        try {

            
            // Update schedule status (assuming a table named 'schedule' and a 'booking_id' column)
            $sql = "UPDATE schedule SET status = 'cancelled' WHERE booking_id = :bookingId";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);
            $stmt->execute();
            
            // Update booking status
            $sql = "UPDATE bookings SET status = 'cancelled' , paymentStatus = 'failed' WHERE booking_id = :bookingId";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);
            $stmt->execute();

            // Send cancellation notifications (implement your notification logic here)
            // Insert notification for cancelled booking
            $customer_id = $customerId;
            $notification_type = 'Booking Cancellation';
            $notificationMessage = "Your booking id number: ".$bookingId." has been cancelled. This is because you did not pay 30 mins before the start of your event."; // Customize if needed
            insertNotification($pdo, $customer_id, $notification_type, $notificationMessage);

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
    
        $sql = "SELECT booking_id, customer_id 
        FROM bookings 
        WHERE paymentStatus = 'pending' 
        AND (
            (CONCAT(start_date, ' ', start_time) >= :currentTimestamp - INTERVAL 30 MINUTE) 
            AND 
            (CONCAT(start_date, ' ', start_time) <= :currentTimestamp + INTERVAL 30 MINUTE)
            OR
            (CONCAT(start_date, ' ', start_time) < :currentTimestamp)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':currentTimestamp', $currentTimestamp, PDO::PARAM_STR);
        $stmt->execute();
    
        $unpaidBookings = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative arrays
    
        foreach ($unpaidBookings as $bookingData) {
            $bookingId = $bookingData['booking_id'];
            $customerId = $bookingData['customer_id'];
            cancelBooking($pdo, $bookingId, $customerId); // Pass customer ID to cancelBooking
        }
    }

    function insertNotification($pdo, $customer_id, $notification_type, $notification_message) {
        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');
    
        $sql = "INSERT INTO notifications (customer_id, notification_type, notification_message, created_at) VALUES (:customer_id, :notification_type, :notification_message, :created_at)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':notification_type', $notification_type);
        $stmt->bindParam(':notification_message', $notification_message);
        $stmt->bindParam(':created_at', $created_at);
        $stmt->execute();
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
