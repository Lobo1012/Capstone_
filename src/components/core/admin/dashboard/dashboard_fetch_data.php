<?php

declare(strict_types=1);

// Retrieves a list of customer data from the database.
function getTotalUsers(PDO $pdo): int {
    try {
        $totalUsersQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM customers) +
                (SELECT COUNT(*) FROM department_users) AS total_users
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

// Total events ongoing display.
function getTotalOngoing(PDO $pdo): int {
    try {
        $totalOngoingQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM schedule WHERE status = 'ongoing') 
                AS total_ongoing
        SQL;

        $stmt = $pdo->prepare($totalOngoingQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_ongoing'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total ongoing bookings failed. Error: ' . $e->getMessage());
    }
}

function getTotalPending(PDO $pdo): int {
    try {
        $totalPendingQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM schedule WHERE status = 'pending') 
                AS total_pending
        SQL;

        $stmt = $pdo->prepare($totalPendingQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_pending'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total pending bookings failed. Error: ' . $e->getMessage());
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
function getTotalPaypalPayment(PDO $pdo): int {
    try {
        $totalPaypalQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentType = 'Paypal') 
                AS total_Paypal
        SQL;

        $stmt = $pdo->prepare($totalPaypalQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_Paypal'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total Paypal payment failed. Error: ' . $e->getMessage());
    }
}

// Total gcash dashboard display.
function getTotalMayaPayment(PDO $pdo): int {
    try {
        $totalMayaQuery = <<<SQL
            SELECT
                (SELECT COUNT(*) FROM bookings WHERE paymentType = 'Maya') 
                AS total_Maya
        SQL;

        $stmt = $pdo->prepare($totalMayaQuery);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            return $row['total_Maya'];
        }

        return 0;
    } catch (PDOException $e) {
        throw new Exception('Retrieving total Maya payment failed. Error: ' . $e->getMessage());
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
        $get_query = 'SELECT bookings.*, customers.first_name, customers.last_name  
        FROM bookings
        INNER JOIN customers ON bookings.customer_id = customers.customer_id
        WHERE bookings.role = :role AND bookings.paymentStatus = :paymentStatus;';
    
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