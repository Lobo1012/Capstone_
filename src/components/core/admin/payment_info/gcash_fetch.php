<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/payment_info.php';

$gcashData = fetchGCashData($pdo);

$gcashId = 1;

// Use the GCash ID to directly access GCash data
$gcash = $gcashData[$gcashId] ?? null;