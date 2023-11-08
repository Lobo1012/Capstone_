<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$admin_data = fetchAdminData($pdo);
$id = $_SESSION['admin_id'] - 1;
$admin_id = '';
$admin_username = '';
$admin_photo = '';
$admin_created = '';

// Fetch admin id.
if (!empty($admin_data) && isset($admin_data[$id]['admin_id'])) {
    $admin_id = $admin_data[$id]['admin_id'];
}

// Fetch admin username.
if (!empty($admin_data) && isset($admin_data[$id]['username'])) {
    $admin_username = $admin_data[$id]['username'];
}

// Fetch admin photo.
if (!empty($admin_data) && isset($admin_data[$id]['photo'])) {
    $admin_photo = $admin_data[$id]['photo'];
}

// Fetch admin created at.
if (!empty($admin_data) && isset($admin_data[$id]['created_at'])) {
    $admin_created = $admin_data[$id]['created_at'];
}