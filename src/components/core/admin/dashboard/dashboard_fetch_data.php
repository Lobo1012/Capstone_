<?php

declare(strict_types=1);

// Retrieves a list of customer data from the database.
function getTotalUsers(PDO $pdo): int {
    try {
        $totalUsersQuery = <<<SQL
        SELECT
            (SELECT COUNT(*) FROM customers) +
            (SELECT COUNT(*) FROM department_users) +
            (SELECT COUNT(*) FROM approvers) AS total_users
        SQL;

        $stmt = $pdo->prepare($totalUsersQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_users'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total users failed. Error: ' . $e->getMessage());
    }
}

// Total events pending display.
function getTotalPending(PDO $pdo): int {
    try {
        $totalPendingsQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM customer_requests WHERE status = 'pending') +
                (SELECT COUNT(*) FROM department_requests WHERE status = 'pending')
                AS total_pending
        SQL;

        $stmt = $pdo->prepare($totalPendingsQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_pending'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total pending requests failed. Error: ' . $e->getMessage());
    }
}

// Total approved dashboard display.
function getTotalApproved(PDO $pdo): int {
    try {
        $totalApprovedQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM customer_requests WHERE status = 'approved') +
                (SELECT COUNT(*) FROM department_requests WHERE status = 'approved')
                AS total_approved
        SQL;

        $stmt = $pdo->prepare($totalApprovedQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_approved'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total approved requests failed. Error: ' . $e->getMessage());
    }
}

// Total events dashboard display.
function getTotalEvents(PDO $pdo): int {
    try {
        $totalEventsQuery = <<<SQL
            SELECT
                COUNT(*) AS total_event
            FROM schedule
            WHERE status = 'scheduled'
        SQL;

        $stmt = $pdo->prepare($totalEventsQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_event'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total events failed. Error: ' . $e->getMessage());
    }
}

// Total paid dashboard display.
function getTotalpaid(PDO $pdo): int {
    try {
        $totalpaidQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentStatus = 'Paid') 
                AS total_paid
        SQL;

        $stmt = $pdo->prepare($totalpaidQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_paid'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total paid requests failed. Error: ' . $e->getMessage());
    }
}

// Total approved dashboard display.
function getTotalpendingPayment(PDO $pdo): int {
    try {
        $totalpendingQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentStatus = 'pending') 
                AS total_pending
        SQL;

        $stmt = $pdo->prepare($totalpendingQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_pending'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total pending payment failed. Error: ' . $e->getMessage());
    }
}

// Total gcash dashboard display.
function getTotalGCashPayment(PDO $pdo): int {
    try {
        $totalGcashQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentType = 'GCash') 
                AS total_Gcash
        SQL;

        $stmt = $pdo->prepare($totalGcashQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_Gcash'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total gcash payment failed. Error: ' . $e->getMessage());
    }
}

// Total gcash dashboard display.
function getTotalWalkinPayment(PDO $pdo): int {
    try {
        $totalCashQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentType = 'Cash') 
                AS total_Cash
        SQL;

        $stmt = $pdo->prepare($totalCashQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_Cash'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total Cash payment failed. Error: ' . $e->getMessage());
    }
}

function getCustomerPaidPayments(object $pdo): array {
    $role = 'outsider-renter';
    $paymentStatus = 'Paid';
    
    try {
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name, customer_requests.event_name,
        customer_requests.organization, customer_requests.description, customer_requests.event_type,
        customer_requests.venue_name, customer_requests.event_started, customer_requests.event_ended,
        customer_requests.equipments,  customer_requests.time_requested,  customer_requests.approver_id    
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        INNER JOIN customer_requests ON bookings.customerRequest_id = customer_requests.request_id WHERE bookings.role = :role AND bookings.paymentStatus = :paymentStatus;';
    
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