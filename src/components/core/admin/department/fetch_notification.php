<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Fetch Notification handler.
$department_id = $_SESSION['department_id'];

$sql = "SELECT * FROM notifications WHERE department_id = ?  ORDER BY created_at DESC;";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(1, $department_id);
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

$department_notif_count = $stmt->rowCount();

echo json_encode([
    'notifications' => $notifications,
    'department_id' => $department_id,
    'department_notif_count' => $department_notif_count
] + (empty($notifications) ? ['notifications' => []] : []));


// Close the database connection.
// $pdo = null;