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