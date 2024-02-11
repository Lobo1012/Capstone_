<?php

declare(strict_types=1);

// Update Customer booking and schedule.
function updateCustomerBooking(
    object $pdo, 
    string $new_venue, 
    string $start_date, 
    string $end_date, 
    string $start_time, 
    string $end_time, 
    int $id,
    string $total_days,
    string $duration_hour,
    string $venue_price,
    string $total_price
): bool {
    try {
        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');
        
        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET venue_name = :venue_name, 
                start_date = :start_date, 
                end_date = :end_date, 
                start_time = :start_time, 
                end_time = :end_time, 
                total_days = :total_days, 
                event_duration = :duration_hour, 
                venueTotal_fee = :venue_price, 
                totalPaymentFee  = :total_price ,
                transaction_date = :transaction_date 
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':venue_name', $new_venue, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_date', $start_date, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $booking_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_price', $venue_price, PDO::PARAM_STR);
        $booking_stmt->bindParam(':total_price', $total_price, PDO::PARAM_STR);
        $booking_stmt->bindParam(':transaction_date', $created_at, PDO::PARAM_STR);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET venue_name = :venue_name, 
                start_date = :start_date, 
                end_date = :end_date, 
                start_time = :start_time, 
                end_time = :end_time, 
                date_scheduled = :date_scheduled
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':venue_name', $new_venue, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_date', $start_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':date_scheduled', $created_at, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Check both conditions for booking and schedule updates
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->execute() && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update Customer booking and schedule failed. Error: ' . $e->getMessage());
    }
}

// Cancel Customer booking and schedule.
function cancelCustomerBooking(object $pdo, int $id): bool {
    try {
        $pdo->beginTransaction();

        $new_status = 'cancelled';

        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET status = :status
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET status = :status   
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Check both conditions for booking and schedule updates
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->execute() && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Cancel Customer booking and schedule failed. Error: ' . $e->getMessage());
    }
}

// Cancel Customer booking and schedule.
function cancelCustomerPendingBooking(object $pdo, int $id): bool {
    try {
        $pdo->beginTransaction();

        $new_status = 'cancelled';
        $pay_status = 'failed';

        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET status = :status, paymentStatus = :pay_status
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':pay_status', $pay_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET status = :status   
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Check both conditions for booking and schedule updates
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->execute() && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Cancel Customer booking and schedule failed. Error: ' . $e->getMessage());
    }
}

// Delete Customer booking and schedule.
function deleteCustomerBooking(object $pdo, int $id): bool {
    try {
        $pdo->beginTransaction();

        $schedule_query = <<<'SQL'
            DELETE FROM schedule 
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $schedule_stmt->execute();

        $booking_query = <<<'SQL'
            DELETE FROM bookings
            WHERE booking_id = :id;
        SQL;

        $booking_stmt = $pdo->prepare($booking_query);
        $booking_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $booking_stmt->execute();

        // Check if both the booking and schedule deletions were successful
        if ($booking_stmt->rowCount() > 0 && $schedule_stmt->rowCount() > 0) {
            $pdo->commit();
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete Customer booking and schedule failed. Error: ' . $e->getMessage());
    }
}


// Get Customer booking event name.
function getEventName(object $pdo, int $id): ?string {
    try {
        $get_query = <<<'SQL'
            SELECT event_name 
            FROM bookings
            WHERE booking_id = :id;
        SQL;
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['event_name'] ?? null;
    } catch (Exception $e) {
        throw new Exception('Fetch Customer booking event name failed. Error: ' . $e->getMessage());
    }
}

function getFormattedDateAndTimeRange(object $pdo, int $id): ?string {
    try {
        $stmt = $pdo->prepare('SELECT start_date, end_date, start_time, end_time FROM bookings WHERE booking_id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($result) {
            $startDate = DateTime::createFromFormat('Y-m-d H:i:s', $result['start_date'] . ' ' . $result['start_time']);
            $endDate = DateTime::createFromFormat('Y-m-d H:i:s', $result['end_date'] . ' ' . $result['end_time']);
    
            $formattedStartDate = $startDate->format('M d');
            $formattedEndDate = $endDate->format('M d, Y');
    
            $formattedRange = $formattedStartDate;
            if ($startDate->format('Y-m-d') === $endDate->format('Y-m-d')) {
            $formattedRange .= ', ' . $startDate->format('Y');
            } elseif ($startDate->format('Y-m') === $endDate->format('Y-m')) {
            $formattedRange .= ' - ' . $formattedEndDate;
            } else {
            $formattedRange .= ' - ' . $formattedEndDate;
            }
    
            $formattedRange .= ' ' . $startDate->format('g:iA') . ' to ' . $endDate->format('g:iA');
            return $formattedRange;
        } else {
            return null;
        }
        } catch (Exception $e) {
        throw new Exception('Fetch booking date and time range failed. Error: ' . $e->getMessage());
        }
    }


// Function to insert Customer notification into the database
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

// Function to insert admin notification into the database
function insertAdminNotification($pdo, $notif_type, $notif_message) {
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO admin_notifications (notification_type, notification_message, created_at) VALUES (:notif_type, :notif_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notif_type', $notif_type);
    $stmt->bindParam(':notif_message', $notif_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
}

// Gets customer email.
function getCustomerEmail(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT email FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer email failed. Error: ' . $e->getMessage());
    }
}

// Get customer contact number
function getCustomerContact(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT phone FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['phone'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer phone failed. Error: ' . $e->getMessage());
    }
}
function getCustomerName(object $pdo, int $customer_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM customers WHERE customer_id = :customer_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':customer_id', $customer_id);

        if ($stmt->execute()) {
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($customer) {
                return $customer['first_name'] . ' ' . $customer['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer name failed. Error: ' . $e->getMessage());
    }
}