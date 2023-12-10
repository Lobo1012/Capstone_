<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Fetch Notification handler.

$sql = "SELECT * FROM cashier_notifications ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$notifications = [];
while ($row = $stmt->fetch()) {
    $notification = [
        'notification_id' => $row['notification_id'],
        'notification_type' => $row['notification_type'],
        'notification_message' => $row['notification_message'],
        'created_at' => $row['created_at']
    ];
    array_push($notifications, $notification);
}

$cashier_notif_count = $stmt->rowCount();

echo json_encode([
    'notifications' => $notifications,
    'cashier_notif_count' => $cashier_notif_count
] + (empty($notifications) ? ['notifications' => []] : []));

// Close the database connection.
// $pdo = null;