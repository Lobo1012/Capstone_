<?php

declare(strict_types=1);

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
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role;';
    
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

function getAllCustomerScheduledBookings(object $pdo): array {
    $role = 'outsider-renter';
    $status = 'scheduled';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.status = :status; ';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getAllCustomerPendingBookings(object $pdo): array {
    $role = 'outsider-renter';
    $status = 'pending';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.status = :status; ';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getAllCustomerEndedBookings(object $pdo): array {
    $role = 'outsider-renter';
    $status = 'ended';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.status = :status; ';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getAllCustomerOngoingBookings(object $pdo): array {
    $role = 'outsider-renter';
    $status = 'ongoing';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.status = :status; ';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}


function getAllCustomerCancelledBookings(object $pdo): array {
    $role = 'outsider-renter';
    $status = 'Cancelled';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.status = :status; ';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer walk-in payments.
function getCustomerWalkinPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Cash';
    $paymentStatus = 'pending';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerWalkinPaid(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Cash';
    $paymentStatus = 'paid';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer GCash payments.
function getCustomerPaypalPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Paypal';
    $paymentStatus = 'pending';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer GCash payments.
function getCustomerMayaPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Maya';
    $paymentStatus = 'pending';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerPaypalPaid(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Paypal';
    $paymentStatus = 'paid';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}
function getCustomerMayaPaid(object $pdo): array {
    $role = 'outsider-renter';
    $paymentType = 'Maya';
    $paymentStatus = 'paid';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentType = :paymentType
        AND paymentStatus = :paymentStatus;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentType', $paymentType, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer pending payments.
function getCustomerPendingPayments(object $pdo): array {
    $role = 'outsider-renter';
    // $paymentStatus = 'pending';
    
    try {
        $get_query = "SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentStatus IN ('pending', 'To be followed')";
    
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

function getCustomerFailedPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentStatus = 'failed';
    
    try {
        $get_query = "SELECT bookings.*, customers.first_name, customers.last_name, customers.phone  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentStatus = :paymentStatus";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer bookings with Id.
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

function getCustomerPaidPaymentById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    $paymentStatus = 'paid';
    
    try {
        $get_query = "SELECT * FROM bookings WHERE customer_id = :customer_id AND paymentStatus = :paymentStatus;";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerFailedPaymentById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    $paymentStatus = 'failed';
    
    try {
        $get_query = "SELECT * FROM bookings WHERE customer_id = :customer_id AND paymentStatus = :paymentStatus;";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}

function getCustomerPendingPaymentById(object $pdo): array {
    $customer_id = $_SESSION['customer_id'];
    $paymentStatus = 'pending';
    
    try {
        $get_query = "SELECT * FROM bookings WHERE customer_id = :customer_id AND paymentStatus = :paymentStatus;";
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $get_stmt->bindParam(':paymentStatus', $paymentStatus, PDO::PARAM_STR);
        $get_success = $get_stmt->execute();

        if ($get_success) {
            return $get_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Get customer booking failed. Error: ' . $e->getMessage());
    }
}


// Fetch customer requests by Id.
function getCustomerRequestById(object $pdo, string $booking): array {
    try {
        $get_query = 'SELECT * FROM bookings WHERE booking_id = :id;';
    
        $get_stmt = $pdo->prepare($get_query);
        $get_stmt->bindParam(':id', $booking, PDO::PARAM_INT);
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

// Fetch customer role.
function getRole($pdo, $customer_id) {
    $stmt = $pdo->prepare("SELECT role FROM customers WHERE customer_id = :customer_id");

    $stmt->bindParam(':customer_id', $customer_id);

    if ($stmt->execute()) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['role'] ?? null;
    } else {
        throw new Exception("Failed to retrieve role");
    }
}

// Fetch customer event name.
function getEventName(object $pdo, int $booking_id): ?string {
    $stmt = $pdo->prepare('SELECT event_name FROM bookings WHERE booking_id = :booking_id');

    $stmt->bindParam(':booking_id', $booking_id);

    if ($stmt->execute()) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['event_name'] ?? null;
    } else {
        throw new Exception("Failed to retrieve event name");
    }
}

// Fetch customer payment type.
function getPaymentType(object $pdo, int $id): ?string {
    $stmt = $pdo->prepare('SELECT paymentType FROM bookings WHERE customer_id = :customer_id');

    $stmt->bindParam(':customer_id', $id);

    if ($stmt->execute()) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['paymentType'] ?? null;
    } else {
        throw new Exception("Failed to retrieve payment type");
    }
}

// Fetch customer booking Id.
function getBookingId($pdo) {
    $stmt = $pdo->prepare("SELECT MAX(booking_id) AS max_booking_id FROM bookings");

    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result === null) {
        return 1;
    } else {
        return $result['max_booking_id'] + 1;
    }
}

// Fetch venue Id.
function getVenueIdbyName($pdo, $venue_name) {
    $stmt = $pdo->prepare("SELECT venue_id FROM venues WHERE venue_name = :venue_name");

    $stmt->bindParam(':venue_name', $venue_name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result === null) {
        return 0;
    } else {
        return $result['venue_id'];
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
    string $reference_number,
    string $qrIDText,
    string $prep_time,
    string $venue_id
): bool {
    try {
        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');
            
        $payment_status = 'pending';
        $status = 'pending';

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
                qr_code, 
                transaction_date,
                preparation_time,
                venue_id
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
                :qr_code, 
                :transaction_date,
                :preparation_time,
                :venue_id
            );
        SQL;

        $booking_stmt = $pdo->prepare($insert_query);
        $booking_stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $booking_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_STR);
        $booking_stmt->bindParam(':event_name', $event_name, PDO::PARAM_STR);
        $booking_stmt->bindParam(':organization', $organization, PDO::PARAM_STR);
        $booking_stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $booking_stmt->bindParam(':event_type', $event_type, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_name', $venue_name, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_date', $date_started, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_date', $date_ended, PDO::PARAM_STR);
        $booking_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':total_days', $total_days, PDO::PARAM_STR);
        $booking_stmt->bindParam(':duration_hour', $duration_hour, PDO::PARAM_STR);
        $booking_stmt->bindParam(':headcount', $headcount, PDO::PARAM_STR);
        $booking_stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_price', $venue_price, PDO::PARAM_STR);
        $booking_stmt->bindParam(':total_price', $total_price, PDO::PARAM_STR);
        $booking_stmt->bindParam(':paymentType', $payment_option, PDO::PARAM_STR);
        $booking_stmt->bindParam(':paymentStatus', $payment_status, PDO::PARAM_STR);
        $booking_stmt->bindParam(':book_ref_number', $reference_number, PDO::PARAM_STR);
        $booking_stmt->bindParam(':qr_code', $qrIDText, PDO::PARAM_STR);
        $booking_stmt->bindParam(':transaction_date', $created_at, PDO::PARAM_STR);
        $booking_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $booking_stmt->bindParam(':venue_id', $venue_id, PDO::PARAM_STR);
        $booking_stmt->execute();
        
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
                date_scheduled,
                preparation_time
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
                :date_scheduled,
                :preparation_time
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
        $schedule_stmt->bindParam(':date_scheduled', $created_at, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':preparation_time', $prep_time, PDO::PARAM_STR);
        $schedule_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Create booking schedule failed. Error: ' . $e->getMessage());
    }
}

// Update the pending booking.
function updatePendingBooking(
    object $pdo, 
    string $new_venue, 
    string $date_started, 
    string $date_ended, 
    string $start_time, 
    string $end_time,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $updated_at = $date_time->format('Y-m-d H:i:s');

        $bookings_update = <<<'SQL'
            UPDATE bookings
            SET venue_name = :newVenue, 
                start_date = :dateStarted, 
                end_date = :dateEnded, 
                start_time = :startTime, 
                end_time = :endTime,
                updated_at = : updated_at
            WHERE booking_id = :id;
        SQL;

        $bookings_stmt = $pdo->prepare($bookings_update);
        $bookings_stmt->bindParam(':newVenue', $new_venue, PDO::PARAM_STR);
        $bookings_stmt->bindParam(':dateStarted', $date_started, PDO::PARAM_STR);
        $bookings_stmt->bindParam(':dateEnded', $date_ended, PDO::PARAM_STR);
        $bookings_stmt->bindParam(':startTime', $start_time, PDO::PARAM_STR);
        $bookings_stmt->bindParam(':endTime', $end_time, PDO::PARAM_STR);
        $bookings_stmt->bindParam('updated_at', $updated_at, PDO::PARAM_STR);
        $bookings_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $bookings_stmt->execute();

        $schedule_update = <<<'SQL'
            UPDATE schedule
            SET venue_name = :newVenue, 
                start_date = :dateStarted, 
                end_date = :dateEnded, 
                start_time = :startTime, 
                end_time = :endTime, 
                updated_at = : updated_at
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_update);
        $schedule_stmt->bindParam(':newVenue', $new_venue, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':dateStarted', $date_started, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':dateEnded', $date_ended, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':startTime', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':endTime', $end_time, PDO::PARAM_STR);
        $bookings_stmt->bindParam('updated_at', $updated_at, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $schedule_stmt->execute();

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update pending booking failed. Error: ' . $e->getMessage());
    }
}

// Update payment method.
function updatePaymentMethod(object $pdo, string $selected_payment, int $id): bool {
    try {
        $bookings_update = <<<'SQL'
            UPDATE bookings
            SET paymentType = :payment_type
            WHERE booking_id = :id;
        SQL;
        
        $stmt = $pdo->prepare($bookings_update);
        $stmt->bindParam(':payment_type', $selected_payment, PDO::PARAM_STR, 20);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update booking payment method failed. Error: ' . $e->getMessage());
    }
}

// Fetch customer scheduled and ended bookings.
function getCustomerScheduledBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND (b.status = 'scheduled' OR b.status = 'ongoing');
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer scheduled and ended bookings: ' . $e->getMessage());
    }
}

// Fetch customer pending bookings.
function getCustomerPendingBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.status = 'pending';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer pending bookings: ' . $e->getMessage());
    }
}

function getCustomerEndedBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.status = 'ended';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer ended bookings: ' . $e->getMessage());
    }
}

// Fetch customer cancelled bookings.
function getCustomerCancelledBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.status = 'cancelled';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer cancelled bookings: ' . $e->getMessage());
    }
}

// Fetch customer bookings with payment status 'paid'.
function getCustomerPaidPaymentBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.paymentStatus = 'paid';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer paid bookings: ' . $e->getMessage());
    }
}

// Fetch customer bookings with payment status 'pending'.
function getCustomerPendingPaymentBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.paymentStatus = 'pending';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer pending bookings: ' . $e->getMessage());
    }
}

// Fetch customer bookings with payment status 'failed'.
function getCustomerFailedPaymentBookings(object $pdo): array {
    try {
        $query = <<<'SQL'
            SELECT *
            FROM bookings b
            JOIN schedule s ON b.booking_id = s.booking_id
            WHERE b.customer_id = :customer_id
            AND b.paymentStatus = 'failed';
        SQL;

        $customer_id = $_SESSION['customer_id'];

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    } catch (Exception $e) {
        throw new Exception('Error fetching customer failed payment bookings: ' . $e->getMessage());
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

// Fetch customer's booking row.
function getCustomerBookingRow(object $pdo, int $id): string {
    try {
        $get_query = <<<'SQL'
            SELECT *
            FROM bookings
            WHERE booking_id = :id;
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
            SELECT bookings.*, customers.first_name, customers.last_name, venues.price 
            FROM bookings
            INNER JOIN customers ON bookings.customer_id = customers.customer_id
            INNER JOIN venues ON bookings.venue_name  = venues.venue_name 
            WHERE booking_id = :id;
        SQL;

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Fetch only one row (assuming a unique booking_id)
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Format dates and times as needed
            $row['startdate'] = $row['start_date'] . ' ' . $row['start_time'];
            $row['enddate'] = $row['end_date'] . ' ' . $row['end_time'];
            $row['sdate'] = date('F d, Y', strtotime($row['start_date']));
            $row['edate'] = date('F d, Y', strtotime($row['end_date']));
            $row['stime'] = date('h:i A', strtotime($row['start_time']));
            $row['etime'] = date('h:i A', strtotime($row['end_time']));
            $row['time'] = $row['stime'] . ' - ' . $row['etime'];

            return json_encode($row);
        } else {
            return ''; // Or consider returning a more informative response
        }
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
            WHERE booking_id = :id;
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


function paypalPaymentSuccess(PDO $pdo, int $booking_id): bool {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $date_now = $date_time->format('Y-m-d H:i:s');
    $payment_status = 'paid';
    $new_status = 'scheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status, payment_date = :payment_date WHERE booking_id = :booking_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :booking_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':payment_date', $date_now, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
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
        throw new Exception('Failed. Error: ' . $e->getMessage());
    }
}

function paypalPaymentCancelled(PDO $pdo, int $booking_id): bool {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $date_now = $date_time->format('Y-m-d H:i:s');
    $payment_status = 'failed';
    $new_status = 'cancelled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status, payment_date = :payment_date WHERE booking_id = :booking_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :booking_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':payment_date', $date_now, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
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
        throw new Exception('Paypal failed. Error: ' . $e->getMessage());
    }
}

function paidWalkinBooking(PDO $pdo, int $booking_id): bool {

    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $date_now = $date_time->format('Y-m-d H:i:s');
    $payment_status = 'paid';
    $new_status = 'scheduled';

    try {
        $updateBookingsQuery = "UPDATE bookings SET paymentStatus = :payment_status, status = :booking_status, payment_date = :payment_date WHERE booking_id = :booking_id";
        $updateSchedulesQuery = "UPDATE schedule SET status = :schedule_status WHERE booking_id = :booking_id";

        $pdo->beginTransaction();

        $updateBookingsStatement = $pdo->prepare($updateBookingsQuery);
        $updateBookingsStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $updateBookingsStatement->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':booking_status', $new_status, PDO::PARAM_STR);
        $updateBookingsStatement->bindParam(':payment_date', $date_now, PDO::PARAM_STR);

        $updateSchedulesStatement = $pdo->prepare($updateSchedulesQuery);
        $updateSchedulesStatement->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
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

// Fetch customer booking data. Fetch QR Code.
function fetchCustomerBookingData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM bookings;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $bookings_data = [];

        while ($booking = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings_data[$booking['booking_id']] = $booking;
        }

        return $bookings_data;
    } catch (Exception $e) {
        throw new Exception('Fetch bookings data failed. Error: ' . $e->getMessage());
    }
}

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
        $booking_query = <<<'SQL'
            UPDATE bookings 
            SET venue_name = :venue_name, start_date = :start_date, end_date = :end_date, 
            start_time = :start_time, end_time = :end_time, total_days = :total_days, 
            event_duration = :duration_hour, venueTotal_fee = :venue_price, totalPaymentFee  = :total_price  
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
        $booking_stmt->execute();

        $schedule_query = <<<'SQL'
            UPDATE schedule 
            SET venue_name = :venue_name, start_date = :start_date, end_date = :end_date, start_time = :start_time, end_time = :end_time  
            WHERE booking_id = :id;
        SQL;

        $schedule_stmt = $pdo->prepare($schedule_query);
        $schedule_stmt->bindParam(':venue_name', $new_venue, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_date', $start_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_date', $end_date, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':start_time', $start_time, PDO::PARAM_STR);
        $schedule_stmt->bindParam(':end_time', $end_time, PDO::PARAM_STR);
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

function getCustomerBookingsById(object $pdo, string $booking_id): array {
    try {
        $get_query = 'SELECT * FROM bookings WHERE booking_id = :booking_id';
        $getStmt = $pdo->prepare($get_query);
        $getStmt->bindParam(':booking_id', $booking_id);
        $getStmt->execute();

        $customerBookings = $getStmt->fetchAll(PDO::FETCH_ASSOC); // Fetch directly into the result array

        return $customerBookings;
    } catch (Exception $e) {
        throw new Exception('Get all customer bookings by booking_id failed. Error: ' . $e->getMessage());
    }
}

// Function to reject conflicting department and customer request.
function cancelCustomerUnpaidBookings(
    object $pdo, string $venue_name, string $date_started, string $date_ended,
    string $start_time, string $end_time, int $booking_id
): bool {
    try {
    
        // Get the starting datetime and venue of the approved request for customer
        $customer_query = <<<'SQL'
            SELECT start_date, end_date, start_time, end_time, venue_name
            FROM bookings
            WHERE booking_id = :booking_id;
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
            $customer_update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);

            // Execute both statements
            $schedule_update_success = $schedule_update_stmt->execute();
            $customer_update_success = $customer_update_stmt->execute();
        
            // Return true only if both updates were successful
            return $schedule_update_success && $customer_update_success;
            }
        
            return false;
        } catch (Exception $e) {
            throw new Exception('Update status to cancel failed. Error: ' . $e->getMessage());
        }
}

