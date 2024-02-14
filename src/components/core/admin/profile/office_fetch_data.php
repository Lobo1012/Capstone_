<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$officeData = fetchOfficeData($pdo);

$officeId = $_SESSION['office_id'];

// Use the office ID from the session to directly access office data
$office = $officeData[$officeId] ?? null;

$office_notif_id = $_SESSION['office_id'];

$office_notifications = fetchOfficeNotification($pdo, $office_notif_id);

$office_notif_count = count($office_notifications);