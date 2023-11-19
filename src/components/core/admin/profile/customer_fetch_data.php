<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$customer_data = fetchCustomerData($pdo);
$id = $_SESSION['customer_id'] - 1;
$customer_id = '';
$customer_firstname = '';
$customer_lastname = '';
$customer_photo = '';
$customer_created = '';

// Fetch customer id.
if (!empty($customer_data) && isset($customer_data[$id]['customer_id'])) {
    $customer_id = $customer_data[$id]['customer_id'];
}

// Fetch customer firstname.
if (!empty($customer_data) && isset($customer_data[$id]['first_name'])) {
    $customer_firstname = $customer_data[$id]['first_name'];
}

// Fetch customer lastname.
if (!empty($customer_data) && isset($customer_data[$id]['last_name'])) {
    $customer_lastname = $customer_data[$id]['last_name'];
}

// Fetch customer photo.
if (!empty($customer_data) && isset($customer_data[$id]['photo'])) {
    $customer_photo = $customer_data[$id]['photo'];
}

// Fetch customer created at.
if (!empty($customer_data) && isset($customer_data[$id]['created_at'])) {
    $customer_created = $customer_data[$id]['created_at'];
}

$customer_notif_id = $_SESSION['customer_id'];

$customer_notifications = fetchCustomerNotification($pdo, $customer_notif_id);

$customer_notif_count = count($customer_notifications);
