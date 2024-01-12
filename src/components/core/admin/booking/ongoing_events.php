<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/booking.php';

// Check if it's a POST request from the JavaScript AJAX call
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $date_now = $date_time->format('Y-m-d H:i:s');

    $pdo->beginTransaction(); // Start a database transaction

    // Update the schedule table
    $sql = "UPDATE schedule SET status = 'ongoing' WHERE CONCAT(start_date, ' ', start_time) <= :date_now 
            AND CONCAT(end_date, ' ', end_time) > :date_now 
            AND status NOT IN ('cancelled', 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':date_now', $date_now, PDO::PARAM_STR);
    $stmt->execute();

    // Update the bookings table (assuming a column named 'schedule_id' references the schedule)
    $sql = "UPDATE bookings SET status = 'ongoing' WHERE booking_id IN (SELECT booking_id FROM schedule WHERE status = 'ongoing')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $sql = "UPDATE school_events SET status = 'ongoing' WHERE school_event_id IN (SELECT school_event_id FROM schedule WHERE status = 'ongoing')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $pdo->commit(); // Commit the transaction if both updates succeed

    echo "Schedule and bookings updated successfully!";
  } catch (PDOException $e) {
    $pdo->rollBack(); // Rollback the transaction if any error occurs
    http_response_code(500);
    echo "Error updating schedule and bookings: " . $e->getMessage();
  }
}

// Close the database connection
$pdo = null;
