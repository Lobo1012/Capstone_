<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Clear Notification handler.
if (isset($_POST['departmentNotifId'])) {
    $departmentNotifId = $_POST['departmentNotifId'];

    // Delete all notifications for the specified department ID
    $sql = "DELETE FROM notifications WHERE department_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(1, $departmentNotifId);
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