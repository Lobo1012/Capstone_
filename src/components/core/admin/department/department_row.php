<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/department.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $dept_id = (int)$_POST['id'];
    
    echo getDepartmentUserRow($pdo, $dept_id);
}

// Close the database connection.
$pdo = null;