<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department.php';

// Check if the 'id' parameter is provided in the POST request.
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Call the function to get the JSON result.
    $result = getDepartmentByIdAndReturnJson($pdo, $id);

    // Output the JSON result.
    echo $result;

    // Close the database connection.
    $pdo = null;
}