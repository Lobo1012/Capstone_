<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$approver_data = fetchApproverData($pdo);
$id = $_SESSION['approver_id'] - 1;
$approver_id = '';
$approver_firstname = '';
$approver_lastname = '';
$approver_photo = '';
$approver_created = '';

// Fetch approver id.
if (!empty($approver_data) && isset($approver_data[$id]['approver_id'])) {
    $approver_id = $approver_data[$id]['approver_id'];
}

// Fetch approver firstname.
if (!empty($approver_data) && isset($approver_data[$id]['first_name'])) {
    $approver_firstname = $approver_data[$id]['first_name'];
}

// Fetch approver lastname.
if (!empty($approver_data) && isset($approver_data[$id]['last_name'])) {
    $approver_lastname = $approver_data[$id]['last_name'];
}

// Fetch approver photo.
if (!empty($approver_data) && isset($approver_data[$id]['photo'])) {
    $approver_photo = $approver_data[$id]['photo'];
}

// Fetch approver created at.
if (!empty($approver_data) && isset($approver_data[$id]['created_at'])) {
    $approver_created = $approver_data[$id]['created_at'];
}