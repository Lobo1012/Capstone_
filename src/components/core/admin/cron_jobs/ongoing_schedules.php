<?php

require_once __DIR__ . '/../../../../database/conn.php';

date_default_timezone_set('Asia/Manila');
$date_time = new DateTime();
$current_date = $date_time->format('Y-m-d H:i:s');

// Update ongoing events
$sql = "UPDATE `schedule` SET status = 'ongoing' WHERE event_started <= :current_date AND event_ended >= :current_date";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':current_date', $current_date);
$stmt->execute();

// Update ongoing bookings
$sql = "UPDATE `bookings` SET status = 'ongoing' WHERE booking_id IN (SELECT booking_id FROM `schedule` WHERE status = 'ongoing')";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Close the database connection.
$pdo = null;

?>
