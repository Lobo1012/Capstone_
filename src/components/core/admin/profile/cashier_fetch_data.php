<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$cashierData = fetchCashierData($pdo);

$cashierId = $_SESSION['cashier_id'];

// Use the cashier ID from the session to directly access cashier data
$cashier = $cashierData[$cashierId] ?? null;