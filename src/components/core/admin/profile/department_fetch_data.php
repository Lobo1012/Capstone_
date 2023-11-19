<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$department_data = fetchDepartmentData($pdo);
$id = $_SESSION['department_id'] - 1;
$department_id = '';
$department_firstname = '';
$department_lastname = '';
$department_photo = '';
$department_created = '';

// Fetch department id.
if (!empty($department_data) && isset($department_data[$id]['department_id'])) {
    $department_id = $department_data[$id]['department_id'];
}

// Fetch department firstname.
if (!empty($department_data) && isset($department_data[$id]['first_name'])) {
    $department_firstname = $department_data[$id]['first_name'];
}

// Fetch department lastname.
if (!empty($department_data) && isset($department_data[$id]['last_name'])) {
    $department_lastname = $department_data[$id]['last_name'];
}

// Fetch department photo.
if (!empty($department_data) && isset($department_data[$id]['photo'])) {
    $department_photo = $department_data[$id]['photo'];
}

// Fetch department created at.
if (!empty($department_data) && isset($department_data[$id]['created_at'])) {
    $department_created = $department_data[$id]['created_at'];
}

$dept_notif_id = $_SESSION['department_id'];

$dept_notifications = fetchDeptNotification($pdo, $dept_notif_id);

$dept_notif_count = count($dept_notifications);