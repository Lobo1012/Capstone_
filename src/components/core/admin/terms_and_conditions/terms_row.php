<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/terms.php';

// Check if an 'id' is provided via POST request.
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    echo getTermsRow($pdo, $id);
}

// Close the database connection.
$pdo = null;