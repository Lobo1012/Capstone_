<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/department.php';

// Check if a venue id is provided via POST request.
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    echo getDepartmentTypeRow($pdo, $id);
}

// Close the database connection.
$pdo = null;