<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Fetch Notification handler.
$admin_id = $_SESSION['admin_id'];

$sql = "SELECT * FROM notifications WHERE admin_id = ? ORDER BY created_at DESC;";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(1, $admin_id);
$stmt->execute();

$notifications = [];
while ($row = $stmt->fetch()) {
    $notification = [
        'notification_type' => $row['notification_type'],
        'notification_message' => $row['notification_message'],
        'created_at' => $row['created_at']
    ];
    array_push($notifications, $notification);
}

$admin_notif_count = $stmt->rowCount();

echo json_encode([
    'notifications' => $notifications,
    'admin_id' => $admin_id,
    'admin_notif_count' => $admin_notif_count
] + (empty($notifications) ? ['notifications' => []] : []));


// Close the database connection.
// $pdo = null;