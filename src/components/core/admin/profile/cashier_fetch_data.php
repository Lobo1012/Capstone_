<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$cashier_data = fetchCashierData($pdo);
$id = $_SESSION['cashier_id'] - 1;
$cashier_id = '';
$cashier_firstname = '';
$cashier_lastname = '';
$cashier_photo = '';
$cashier_created = '';

// Fetch cashier id.
if (!empty($cashier_data) && isset($cashier_data[$id]['cashier_id'])) {
    $cashier_id = $cashier_data[$id]['cashier_id'];
}

// Fetch cashier firstname.
if (!empty($cashier_data) && isset($cashier_data[$id]['first_name'])) {
    $cashier_firstname = $cashier_data[$id]['first_name'];
}

// Fetch cashier lastname.
if (!empty($cashier_data) && isset($cashier_data[$id]['last_name'])) {
    $cashier_lastname = $cashier_data[$id]['last_name'];
}

// Fetch cashier photo.
if (!empty($cashier_data) && isset($cashier_data[$id]['photo'])) {
    $cashier_photo = $cashier_data[$id]['photo'];
}

// Fetch cashier created at.
if (!empty($cashier_data) && isset($cashier_data[$id]['created_at'])) {
    $cashier_created = $cashier_data[$id]['created_at'];
}