<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/approver.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $approver_id = (int)$_POST['id'];
    
    echo getApproverRow($pdo, $approver_id);
}

// Close the database connection.
$pdo = null;