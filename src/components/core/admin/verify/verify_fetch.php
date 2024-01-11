<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/verify.php';

$booking_data = fetchBookingData($pdo);

$qr_code = isset($_GET['qr_code']) ? $_GET['qr_code'] : null;

// Use the booking reference number to directly access bookings
$booking = $booking_data[$qr_code] ?? null;