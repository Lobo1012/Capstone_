<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/approval.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    echo getDepartmentApprovalRow($pdo, $id);
}

// Close the database connection.
$pdo = null;