<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/admin_session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking.php';

// Function to reject conflicting department and customer request.
function cancellCustomerUnpaidBookings(
    object $pdo, string $venue_name,string $date_started, string $date_ended,
    string $start_time, string $end_time, int $booking_id): bool {
      try {
    
        // Get the starting datetime and venue of the approved request for customer
        $customer_query = <<<'SQL'
          SELECT start_date, end_date, start_time, end_time, venue_name
          FROM bookings
          WHERE booking_id = :booking_id
          AND paymentStatus = 'pending';
        SQL;
    
        $customer_stmt = $pdo->prepare($customer_query);
        $customer_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $customer_stmt->execute();
        $customer_result = $customer_stmt->fetch(PDO::FETCH_ASSOC);
        $customer_stmt->closeCursor();
    
        if ($customer_result) {
          // Reject requests with the same venue and datetime conflict for department
          $schedule_update_query = <<<'SQL'
            UPDATE schedule
            SET status = 'cancelled'
            WHERE venue_name = :venue_name AND status = 'pending'
            AND ((start_date <= :end_date AND end_date >= :start_date)
              OR (start_date <= :start_date AND end_date >= :end_date))
            AND ((start_time <= :end_time AND end_time >= :start_time)
              OR (start_time <= :start_time AND end_time >= :end_time))
            AND booking_id != :booking_id;
          SQL;
    
          $schedule_update_stmt = $pdo->prepare($schedule_update_query);
          $schedule_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
          $schedule_update_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
          $schedule_update_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
          $schedule_update_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
          $schedule_update_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
          $schedule_update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
          $schedule_update_stmt->execute();
          $schedule_update_stmt->closeCursor();
    
          // Reject requests with the same venue and datetime conflict for customer
          $customer_update_query = <<<'SQL'
            UPDATE bookings
            SET status = 'cancelled', paymentStatus = 'failed'
            WHERE venue_name = :venue_name AND status = 'pending'
            AND ((start_date <= :end_date AND end_date >= :start_date)
              OR (start_date <= :start_date AND end_date >= :end_date))
            AND ((start_time <= :end_time AND end_time >= :start_time)
              OR (start_time <= :start_time AND end_time >= :end_time))
            AND booking_id != :booking_id;
          SQL;
    
          $customer_update_stmt = $pdo->prepare($customer_update_query);
          $customer_update_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
          $customer_update_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
          $customer_update_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
          $customer_update_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
          $customer_update_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
          $customer_update_stmt->bindParam(':request_id', $approve_id, PDO::PARAM_INT);
          $customer_update_stmt->execute();
          $customer_update_stmt->closeCursor();
    
          return true;
        }
    
        return false;
      } catch (Exception $e) {
        throw new Exception('Update status to cancel failed. Error: ' . $e->getMessage());
      }
    }
    
    $cancellBooking = cancellCustomerUnpaidBookings( $pdo, $venue_name, $date_started, $date_ended, $start_time, $end_time, $booking_id);
              
    
    Fix that code I want o set the status of the bookings when the payment status is pending and conflict of schedule and not equal to booking id