<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/cashier.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $cashier_id = (int)$_POST['id'];
    
    echo getCashierRow($pdo, $cashier_id);
}

// Close the database connection.
$pdo = null;