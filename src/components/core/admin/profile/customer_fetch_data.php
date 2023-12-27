<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$customerData = fetchCustomerData($pdo);

$customerId = $_SESSION['customer_id'];

// Use the customer ID from the session to directly access customer data
$customer = $customerData[$customerId] ?? null;

$customer_notif_id = $_SESSION['customer_id'];

$customer_notifications = fetchCustomerNotification($pdo, $customer_notif_id);

$customer_notif_count = count($customer_notifications);