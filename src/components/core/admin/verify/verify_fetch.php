<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/verify.php';

$booking_data = fetchBookingData($pdo);

$ref_num = isset($_GET['ref_num']) ? $_GET['ref_num'] : null;

// Use the booking reference number to directly access bookings
$booking = $booking_data[$ref_num] ?? null;