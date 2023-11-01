<?php

declare(strict_types=1);

/**
 * Validates if the booking is already in the schedule.
 *
 * @param object $pdo The PDO object.
 * @param int $bookingId The ID of the booking.
 * @param string $eventStarted The start date and time of the booking.
 * @param string $eventEnded The end date and time of the booking.
 *
 * @return string An error message if the booking is already in the schedule, or an empty string if the booking is not in the schedule.
 */
function scheduleValidate($pdo, $booking_id, $event_started, $event_ended) {
  // Prepare the SQL query
  $get_sql = <<<'SQL'
    SELECT event_started, event_ended
    FROM schedule
    WHERE (event_started <= :event_ended AND event_ended >= :event_started) OR (event_started >= :event_started AND event_ended <= :event_ended);
  SQL;
  
  // Create a prepared statement
  $stmt = $pdo->prepare($get_sql);

  // Bind the parameters
  // $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
  $stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
  $stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);

  // Execute the statement
  $stmt->execute();

  // Get the result
  $result = $stmt->fetchAll();

  // If the result is not empty, then the booking is already in the schedule
  if (!empty($result)) {
    return 'This booking is already in the schedule.';
  } else {
    return '';
  }
}