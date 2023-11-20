<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Clear Notification handler.
if (isset($_POST['customerNotifId'])) {
    $customerNotifId = $_POST['customerNotifId'];

    // Delete all notifications for the specified customer ID
    $sql = "DELETE FROM notifications WHERE customer_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(1, $customerNotifId);
    $stmt->execute();

    // Check if the deletion was successful
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}

// Close the database connection.
$pdo = null;