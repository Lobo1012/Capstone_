<?php

declare(strict_types=1);

// Create customer approval request.
function createBooking(object $pdo, int $customerRequest_id, int $customer_id, int $totalPaymentFee, string $reference_number): bool {
    $new_status = 'pending';
    $new_paymentStatus = 'pending';
    $role = 'outsider-renter';

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $transaction_date = $date_time->format('Y-m-d H:i:s');

    try {
        $insert_query = <<<'SQL'
            INSERT INTO bookings (customerRequest_id, customer_id, totalPaymentFee, paymentStatus, status, role, book_ref_number, transaction_date )
            VALUES (:customerRequest_id, :customer_id, :totalPaymentFee, :payment_status, :status, :role, :book_ref_number, :transaction_date );
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':customerRequest_id',  $customerRequest_id, PDO::PARAM_INT);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->bindParam(':payment_status', $new_paymentStatus, PDO::PARAM_STR);
        $stmt->bindParam(':status', $new_status, PDO::PARAM_STR);
        $stmt->bindParam(':totalPaymentFee', $totalPaymentFee, PDO::PARAM_INT);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $stmt->bindParam(':transaction_date', $transaction_date, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create customer booking failed. Error: ' . $e->getMessage());
    }
}

// Delete customer approve token.
function deleteApproveToken(object $pdo, int $customerRequest_id): bool {
    try {
        $delete_query = 'UPDATE customer_requests SET approve_token = NULL WHERE request_id = :id';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $customerRequest_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete customer approve token failed. Error: ' . $e->getMessage());
    }
}

// Get customer request approve token.
function getAllCustomerRequestsByApproveToken(object $pdo, string $approve_token): array {
    try {
        $customerRequests = [];

        $get_query = 'SELECT * FROM customer_requests WHERE approve_token = :token';
    
        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':token', $approve_token);
    
        if ($getStmt->execute()) {
            $getSuccess = $getStmt->fetchAll(PDO::FETCH_ASSOC);
    
            if ($getSuccess) {
                foreach ($getSuccess as $customerRequest) {
                    $customerRequests[] = $customerRequest;
                }
            }
        }
        return $customerRequests;
    } catch (Exception $e) {
        throw new Exception('Get all customer requests by approve token failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer bookings.
function displayBookings(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM bookings;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch bookings failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer bookings with id.
function getCustomerBookingById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    
    try {
        $get_query = 'SELECT * FROM bookings WHERE customer_id = :customer_id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer paid bookings.
function getCustomerBookings(object $pdo): array {
    $role = 'outsider-renter';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name,
        customer_requests.organization, customer_requests.description, customer_requests.event_type,
        customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
        customer_requests.equipments,  customer_requests.time_requested,  customer_requests.approver    
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id WHERE bookings.role = :role;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerWalkinPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Cash';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name,
        customer_requests.organization, customer_requests.description, customer_requests.event_type,
        customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
        customer_requests.equipments,  customer_requests.time_requested,  customer_requests.approver 
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id WHERE bookings.role = :role AND bookings.paymentType = :paymentType;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerGCashPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'GCash';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name,
        customer_requests.organization, customer_requests.description, customer_requests.event_type,
        customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
        customer_requests.equipments,  customer_requests.time_requested,  customer_requests.approver  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id WHERE bookings.role = :role AND bookings.paymentType = :paymentType;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerPendingPayments(object $pdo): array {
    $role = 'outsider-renter';
    // $paymentStatus = 'pending';
    
    try {
        $get_query = "SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name,
        customer_requests.organization, customer_requests.description, customer_requests.event_type,
        customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
        customer_requests.equipments,  customer_requests.time_requested,  customer_requests.approver    
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id WHERE bookings.role = :role AND bookings.paymentStatus IN ('pending', 'To be followed')";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        // $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}
// Fetch customer bookings with id.
function getCustomerTransactionById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    
    try {
        $get_query = "SELECT * FROM bookings WHERE customer_id = :customer_id AND paymentType != 'N/A';";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer requests by id.
function getCustomerRequestById(object $pdo, string $request_id): array {
    try {
        $get_query = 'SELECT * FROM customer_requests WHERE request_id = :id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':id', $request_id, PDO::PARAM_INT);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer request failed. Error: ' . $e->getMessage());
    }
}

// Display customer bookings.
function displayUserBookings(object $pdo): void {
    try {
        foreach(displayBookings($pdo) as $booking) {
            echo '<tr>';
                echo '<td>' . htmlspecialchars($booking['event_name']) . '</td>';
                echo '<td>' . htmlspecialchars($booking['organization']) . '</td>';
                echo '<td>' . htmlspecialchars($booking['description']) . '</td>';
                echo '<td>' . htmlspecialchars($booking['venue_name']) . '</td>';
                echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) . '</td>';
                echo '<td>' . htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) . '</td>';
            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch customer bookings failed. Error: ' . $e->getMessage());
    }
}

function getRole($pdo, $customer_id) {
    // Prepare a SQL query to fetch the customer's role
    $stmt = $pdo->prepare("SELECT role FROM customers WHERE customer_id = :customer_id");
    $stmt->bindParam(':customer_id', $customer_id);

    // Execute the query
    if ($stmt->execute()) {
        // Fetch the result
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the role if found, otherwise return null
        return $result['role'] ?? null;
    } else {
        // Handle errors if the query fails
        throw new Exception("Failed to retrieve role");
    }
}
function getBookingId($pdo) {
    // Prepare the SQL query to find the maximum booking_id
    $stmt = $pdo->prepare("SELECT MAX(booking_id) AS max_booking_id FROM bookings");
    $stmt->execute();
    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result === null) {
        return 1;
    } else {
        return $result['max_booking_id'] + 1;
    }
}


// Create customer booking schedule.
function createBookingSchedule(
    object $pdo,
    int $customer_id,
    string $booking_id,
    string $event_name,
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $date_started,
    string $date_ended,
    string $start_time,
    string $end_time,
    string $role,
    string $headcount,
    string $total_days,
    string $duration_hour,
    string $venue_price,
    string $total_price,
    string $payment_option,
    string $reference_number
): bool {

    try {

        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $date_now = $date_time->format('Y-m-d H:i:s');
            
        $payment_status = 'pending';
        $status = 'scheduled';
        // create booking schedule.
        $insert_query = <<<'SQL'
            INSERT INTO bookings (
                customer_id,
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                total_days,
                event_duration,
                headcount,
                status,
                role,
                venueTotal_fee,
                totalPaymentFee,
                paymentType,
                paymentStatus,
                book_ref_number,
                transaction_date
            )
            VALUES (
                :customer_id,
                :booking_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :start_date,
                :end_date,
                :start_time,
                :end_time,
                :total_days,
                :duration_hour,
                :headcount,
                :status,
                :role,
                :venue_price,
                :total_price,
                :paymentType,
                :paymentStatus,
                :book_ref_number,
                :transaction_date
            );
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $insert_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $insert_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $insert_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $insert_stmt->bindParam(':headcount', $headcount, PDO::PARAM_STR);
        $insert_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_price', $venue_price, PDO::PARAM_STR);
        $insert_stmt->bindParam(':total_price', $total_price, PDO::PARAM_STR);
        $insert_stmt->bindParam(':paymentType', $payment_option, PDO::PARAM_STR);
        $insert_stmt->bindParam(':paymentStatus', $payment_status, PDO::PARAM_STR);
        $insert_stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $insert_stmt->bindParam(':transaction_date', $date_now, PDO::PARAM_STR);
        $insert_stmt->execute();
        
        $schedule_insert = <<<'SQL'
            INSERT INTO schedule (
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                start_date,
                end_date,
                start_time,
                end_time,
                status,
                role,
                date_scheduled
            )
            VALUES (
                :book_id,
                :name_event,
                :org,
                :desc,
                :eventype,
                :venue,
                :sdate,
                :edate,
                :stime,
                :etime,
                :stat,
                :event_role,
                :date_scheduled
            );
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_insert);
        $schedule_stmt->bindParam(':book_id', $booking_id, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':name_event', $event_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':org', $organization, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':desc', $description, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':eventype', $event_type, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':venue', $venue_name, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':sdate', $date_started, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':edate', $date_ended, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':stime', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':etime', $end_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':stat', $status, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':event_role', $role, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':date_scheduled', $date_now, PDO::PARAM_STR);
        $schedule_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create booking schedule failed. Error: ' . $e->getMessage());
    }
}

// Create customer booking schedule.
function payLaterBookingSchedule(
    object $pdo,
    int $booking_id,
    string $event_name,
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $booked_by,
    string $role,
    string $payment_option
): bool {
    try {

        $pdo->beginTransaction();
        $status = 'unscheduled';
        // create booking schedule.
        $insert_query = <<<'SQL'
            INSERT INTO schedule (
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                event_started,
                event_ended,
                bookedBy,
                status,
                role
            )
            VALUES (
                :booking_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :event_started,
                :event_ended,
                :bookedBy,
                :schedule_status,
                :role
            );
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $insert_stmt->bindParam(':schedule_status', $status, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->execute();
        
        $payment_status = 'To be followed';

        // Update the status of the booking to scheduled.
        $update_query = <<<'SQL'
            UPDATE bookings
            SET status = :status, paymentType = :paymentType, paymentStatus = :paymentStatus
            WHERE booking_id = :id;
        SQL;

        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':id', $booking_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $update_stmt->bindParam(':paymentType', $payment_option, PDO::PARAM_STR);
        $update_stmt->bindParam(':paymentStatus', $payment_status, PDO::PARAM_STR);
        $update_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create booking schedule failed. Error: ' . $e->getMessage());
    }
}

// Create customer booking schedule.
function createBookingOnline(
    object $pdo,
    int $booking_id,
    string $event_name,
    string $organization,
    string $description,
    string $event_type,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $booked_by,
    string $role,
    string $payment_option
): bool {
    try {

        $pdo->beginTransaction();
        $status = 'unscheduled';
        // create booking schedule.
        $insert_query = <<<'SQL'
            INSERT INTO schedule (
                booking_id,
                event_name,
                organization,
                description,
                event_type,
                venue_name,
                event_started,
                event_ended,
                bookedBy,
                status,
                role
            )
            VALUES (
                :booking_id,
                :event_name,
                :organization,
                :description,
                :event_type,
                :venue_name,
                :event_started,
                :event_ended,
                :bookedBy,
                :schedule_status,
                :role
            );
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $insert_stmt->bindParam(':schedule_status', $status, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->execute();
        
        $payment_status = 'processing';

        // Update the status of the booking to scheduled.
        $update_query = <<<'SQL'
            UPDATE bookings
            SET status = :status, paymentType = :paymentType, paymentStatus = :paymentStatus
            WHERE booking_id = :id;
        SQL;

        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':id', $booking_id, PDO::PARAM_INT);
        $update_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $update_stmt->bindParam(':paymentType', $payment_option, PDO::PARAM_STR);
        $update_stmt->bindParam(':paymentStatus', $payment_status, PDO::PARAM_STR);
        $update_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create booking schedule failed. Error: ' . $e->getMessage());
    }
}

function insertGCashPayment(PDO $pdo, int $customer_id, int $booking_id, string $reference_number, string $screenshot_filename): bool
{
    try {
        $gcash_query = <<<'SQL'
            INSERT INTO gcashPayment (
                booking_id,
                customer_id,
                reference_number,
                screenshot
            )
            VALUES (
                :book_id,
                :customer_id,
                :reference_number,
                :screenshot

            );
        SQL;

        $gcash_stmt = $pdo->prepare($gcash_query);
        $gcash_stmt->bindParam(':book_id', $booking_id, PDO::PARAM_INT);
        $gcash_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $gcash_stmt->bindParam(':reference_number', $reference_number, PDO::PARAM_STR);
        $gcash_stmt->bindParam(':screenshot', $screenshot_filename, PDO::PARAM_STR);
        $gcash_stmt->execute();

        return true; // Return true on successful insertion
    } catch (PDOException $e) {
        // Log the error
        error_log($e->getMessage());

        return false; // Return false on error
    }
}


function editCustomerBooking(object $pdo, int $booking_id, int $request_id, string $event_started, string $event_ended, string $event_duration): bool {
    $updated = false;

    // Update customer_requests table
    $updateRequestQuery = "UPDATE customer_requests SET event_started = :event_started,
                        event_ended = :event_ended, event_duration = :event_duration WHERE request_id = :request_id";

    $updateRequestStmt = $pdo->prepare($updateRequestQuery);
    $updateRequestStmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
    $updateRequestStmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
    $updateRequestStmt->bindParam(':event_duration', $event_duration, PDO::PARAM_STR);
    $updateRequestStmt->bindParam(':request_id', $request_id, PDO::PARAM_INT);
    $updateRequestStmt->execute();

    // Update schedule table
    $updateScheduleQuery = "UPDATE schedule SET event_started = :event_started, event_ended = :event_ended
                            WHERE booking_id = :booking_id";

    $updateScheduleStmt = $pdo->prepare($updateScheduleQuery);
    $updateScheduleStmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
    $updateScheduleStmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
    $updateScheduleStmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $updateScheduleStmt->execute();

    if ($updateRequestStmt->rowCount() > 0 && $updateScheduleStmt->rowCount() > 0) {
        $updated = true;
    }

    return $updated;
}

// Archive customer deleted booking.
function archiveDeletedBooking(
    object $pdo,
    int $booking_id,
    string $event_name,
    string $event_type,
    string $organization,
    string $description,
    string $venue_name,
    string $event_started,
    string $event_ended,
    string $booked_by,
    string $role
): bool {
    try {
        $pdo->beginTransaction();
        
        // Insert the booking into the archive_bookings table.
        $insert_query = <<<'SQL'
            INSERT INTO archive_bookings (event_name, event_type, organization, description, venue_name, event_started, event_ended, bookedBy, role)
            VALUES (:event_name, :event_type, :organization, :description, :venue_name, :event_started, :event_ended, :bookedBy, :role);
        SQL;

        $insert_stmt = $pdo->prepare($insert_query);
        $insert_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $insert_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $insert_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $insert_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_started', $event_started, PDO::PARAM_STR);
        $insert_stmt->bindParam(':event_ended', $event_ended, PDO::PARAM_STR);
        $insert_stmt->bindParam(':bookedBy', $booked_by, PDO::PARAM_STR);
        $insert_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $insert_stmt->execute();

        // Delete the booking from the bookings table.
        $delete_query = 'DELETE FROM bookings WHERE booking_id = :id;';

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $booking_id, PDO::PARAM_INT);
        $stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive customer booking failed. Error: ' . $e->getMessage());
    }
}

function getReferenceNumber(object $pdo, string $booking_id): string|null {
    $get_query = 'SELECT reference_number FROM gcashpayment WHERE booking_id = :booking_id;';

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->execute();

    // Check if a row was found
    if ($stmt->rowCount() > 0) {
        $reference = $stmt->fetch(PDO::FETCH_ASSOC);
        return $reference['reference_number'];
    } else {
        // Return null if no booking found
        return null;
    }
}

function getGPaymentScreenshot(object $pdo, string $booking_id): string|null {
    $get_query = 'SELECT screenshot FROM gcashpayment WHERE booking_id = :booking_id;';

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':booking_id', $booking_id);
    $stmt->execute();

    // Check if a row was found
    if ($stmt->rowCount() > 0) {
        $reference = $stmt->fetch(PDO::FETCH_ASSOC);
        return $reference['screenshot'];
    } else {
        // Return null if no booking found
        return null;
    }
}


function getVenuePriceByName(object $pdo, string $venue_name): string {
    $get_query = 'SELECT price FROM venues WHERE venue_name = :venue_name;';

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $venue_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($venue_row) {
        return $venue_row['price'];
    }
    return 0.0;
}

// Get admin full name.
function getAdminUsername(object $pdo, int $admin_id): string {
    try {
        $get_query = 'SELECT username FROM admin WHERE admin_id = :admin_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':admin_id', $admin_id);

        if ($stmt->execute()) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($admin) {
                return $admin['username'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get admin name failed. Error: ' . $e->getMessage());
    }
}

function calculateVenueRentalDuration($eventStartedTime, $eventEndedTime) {
    // Calculate the duration in seconds
    $durationInSeconds = $eventEndedTime - $eventStartedTime;

    // Convert seconds to hours
    $durationInHours = $durationInSeconds / 3600;

    // Format the duration with 2 decimal places
    $formattedDuration = number_format($durationInHours, 2);

    return $formattedDuration;
}

// Fetch customer's booking row.
function getCustomerBookingRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, customer_requests.*
            FROM bookings
            INNER JOIN customer_requests
            ON bookings.customerRequest_id = customer_requests.request_id
            WHERE customerRequest_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer booking row failed. Error: ' . $e->getMessage());
    }
}

function getCustomerTransactionRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name, customer_requests.venueTotal_fee,
            customer_requests.organization, customer_requests.description, customer_requests.event_type, customer_requests.event_duration,
            customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended, customer_requests.totalEquipmentFee,
            customer_requests.equipments, customer_requests.time_requested, customer_requests.approver   
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id
            WHERE customerRequest_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer booking row failed. Error: ' . $e->getMessage());
    }
}

function getReference(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT bookings.*, gcashpayment.reference_number, gcashpayment.screenshot     
            FROM bookings
            INNER JOIN gcashpayment ON bookings.booking_id = gcashpayment.booking_id  
            WHERE customerRequest_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get customer reference row failed. Error: ' . $e->getMessage());
    }
}


// Get customer full name.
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

// Get cashier full name.
function getCashierName(object $pdo, int $cashier_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM cashiers WHERE cashier_id = :cashier_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':cashier_id', $cashier_id);

        if ($stmt->execute()) {
            $cashier = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cashier) {
                return $cashier['first_name'] . ' ' . $cashier['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get cashier name failed. Error: ' . $e->getMessage());
    }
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

function paidCustomerBooking(PDO $pdo, int $paid_id): bool {
    $payment_status = 'Paid';
    $new_status = 'scheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status WHERE booking_id = :paid_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :paid_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':paid_id', $paid_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':paid_id', $paid_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as paid customer booking failed. Error: ' . $e->getMessage());
    }
}

function updateGcashReference(PDO $pdo, int $update_id, string $reference_number): bool {
    try {
        // Update the reference number in the gcashPayment table
        $updateGcashPaymentQuery = "UPDATE gcashPayment SET reference_number = :reference_number WHERE booking_id = :update_id";
        $updateGcashPaymentStatement = $pdo->prepare($updateGcashPaymentQuery);
        $updateGcashPaymentStatement->bindParam(':reference_number', $reference_number, PDO::PARAM_STR);
        $updateGcashPaymentStatement->bindParam(':update_id', $update_id, PDO::PARAM_INT);
        $updateGcashPaymentSuccess = $updateGcashPaymentStatement->execute();

        // Update the payment status in the bookings table
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = 'processing' WHERE booking_id = :update_id";
        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':update_id', $update_id, PDO::PARAM_INT);
        $updateBookingsSuccess = $updateBookingsStatement->execute();

        return $updateGcashPaymentSuccess && $updateBookingsSuccess;
    } catch (Exception $e) {
        throw new Exception('Updating GCash reference number and booking payment status failed. Error: ' . $e->getMessage());
    }
}


function unverifyGcashPayment(PDO $pdo, int $unverify_id): bool {
    $payment_status = 'unverified';

    try {
        $pdo->beginTransaction();

        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status WHERE booking_id = :unverify_id";

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':unverify_id', $unverify_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);


        $updateBookingsStatement->execute();

        $pdo->commit();

        return true;
    } catch (Exception $e) {
        throw new Exception('Mark as processing customer booking payment status failed. Error: ' . $e->getMessage());
    }
}

function failedGcashPayment(PDO $pdo, int $failed_id): bool {
    $payment_status = 'failed';

    try {
        $pdo->beginTransaction();

        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status WHERE booking_id = :failed_id";

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':failed_id', $failed_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);


        $updateBookingsStatement->execute();

        $pdo->commit();

        return true;
    } catch (Exception $e) {
        throw new Exception('Mark as processing customer booking payment status failed. Error: ' . $e->getMessage());
    }
}

function unpaidCustomerBooking(PDO $pdo, int $unpaid_id): bool {
    $payment_status = 'Unpaid';
    $new_status = 'unscheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status WHERE booking_id = :unpaid_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :unpaid_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':unpaid_id', $unpaid_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':unpaid_id', $unpaid_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as unpaid customer booking failed. Error: ' . $e->getMessage());
    }
}

function undoCustomerBooking(PDO $pdo, int $processing_id): bool {
    $payment_status = 'processing';
    $new_status = 'unscheduled';

    try {
        $pdo->beginTransaction();

        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status WHERE booking_id = :processing_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :processing_id";

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':processing_id', $processing_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':processing_id', $processing_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsStatement->execute();
        $updateSchedulesStatement->execute();

        $pdo->commit();

        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as processing customer booking payment status failed. Error: ' . $e->getMessage());
    }
}


function cancelledCustomerBooking(PDO $pdo, int $cancelled_id): bool {
    $new_status = 'cancelled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET status = :booking_status WHERE booking_id = :cancelled_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :cancelled_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':cancelled_id', $cancelled_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as cancelled customer booking failed. Error: ' . $e->getMessage());
    }
}

function deleteCustomerBooking(PDO $pdo, int $delete_id): bool {
    try {
        $pdo->beginTransaction();

        // Delete all schedules related to the booking
        $deleteSchedulesQuery = "DELETE FROM schedule WHERE booking_id = :delete_id";
        $deleteSchedulesStatement = $pdo->prepare($deleteSchedulesQuery);
        $deleteSchedulesStatement->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $deleteSchedulesStatement->execute();

        // Delete the booking itself
        $deleteBookingsQuery = "DELETE FROM bookings WHERE booking_id = :delete_id";
        $deleteBookingsStatement = $pdo->prepare($deleteBookingsQuery);
        $deleteBookingsStatement->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $deleteBookingsStatement->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Delete customer booking failed. Error: ' . $e->getMessage());
    }
}

function scheduleCustomerBooking(PDO $pdo, int $schedule_id): bool {
    $new_status = 'scheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET  status = :booking_status WHERE booking_id = :schedule_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :schedule_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':schedule_id', $schedule_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as "Scheduled" Customer booking failed. Error: ' . $e->getMessage());
    }
}

function unscheduleCustomerBooking(PDO $pdo, int $unschedule_id): bool {
    $new_status = 'unscheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET status = :booking_status WHERE booking_id = :unschedule_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :unschedule_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':unschedule_id', $unschedule_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':unschedule_id', $unschedule_id, PDO::PARAM_INT);
        $updateSchedulesStatement->bindParam(':schedule_status', $new_status, PDO::PARAM_STR);

        $updateBookingsSuccess = $updateBookingsStatement->execute();
        $updateSchedulesSuccess = $updateSchedulesStatement->execute();

        if ($updateBookingsSuccess && $updateSchedulesSuccess) {
            $pdo->commit();
            return true;
        } else {
            $pdo->rollBack();
            return false;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Mark as "unscheduled" Customer booking failed. Error: ' . $e->getMessage());
    }
}


// Function to insert customer notification into the database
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

// Function to insert approver notification into the database
function insertApproverNotification($pdo, $notification_type, $notification_message) {
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO approver_notifications (notification_type, notification_message, created_at) VALUES (:notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
};

// Function to insert approver notification into the database
function insertCashierNotification($pdo, $notification_type, $notification_message) {    
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $created_at = $date_time->format('Y-m-d H:i:s');

    $sql = "INSERT INTO cashier_notifications (notification_type, notification_message, created_at) VALUES (:notification_type, :notification_message, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':notification_type', $notification_type);
    $stmt->bindParam(':notification_message', $notification_message);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->execute();
};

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

function generate_reference_number($pdo) {
    try {
        // Generate a random 10-digit number as a string to ensure compatibility with str_pad
        $random_number_str = strval(mt_rand(1, 9999999999));

        // Pad the string with leading zeros to guarantee a 10-digit length
        $random_number = str_pad($random_number_str, 10, '0', STR_PAD_LEFT);

        // Check if the generated reference number already exists in the database
        $sql = "SELECT COUNT(*) FROM bookings WHERE book_ref_number = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$random_number]);
        $exists = (int)$stmt->fetchColumn();

        // If the number already exists, recursively call this function to generate a new one
        if ($exists > 0) {
            return generate_reference_number($pdo);
        }

        return $random_number;  // Return the unique reference number
    } catch (PDOException $e) {
        // Handle potential database errors gracefully
        echo "Error: " . $e->getMessage();
        return "";  // Return an empty string to indicate an error
    }
}
