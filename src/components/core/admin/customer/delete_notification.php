<?php
// delete_notification.php

require_once __DIR__ . '/../../../../database/conn.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $notificationIdToDelete = $_POST['notification_id'];

        // Perform the deletion query
        $sql = "DELETE FROM notifications WHERE notification_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$notificationIdToDelete]);

        // Send a success response
        echo json_encode(['success' => true]);
    } else {
        // Invalid request method
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request method']);
    }
?>
