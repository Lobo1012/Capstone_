<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    try {
        // SQL query to delete all notifications for the approver
        $sql = "DELETE FROM approver_notifications";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        // Close the database connection
        $pdo = null;

        // Send a success response
        echo json_encode(['success' => true]);

    } catch (PDOException $e) {
        // Handle database errors
        echo json_encode(['error' => 'Failed to clear notifications.']);
    }
} else {
    // Send an error response for non-POST requests
    echo json_encode(['error' => 'Invalid request method.']);
}

