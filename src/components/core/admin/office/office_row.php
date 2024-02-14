<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/office.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $office_id = (int)$_POST['id'];
    
    echo getOfficeUserRow($pdo, $office_id);
}

// Close the database connection.
$pdo = null;