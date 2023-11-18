<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/venue.php';

// Check if a venue name is provided via GET request.
if (isset($_GET['name'])) {
    $venue_name = $_GET['name'];

    echo getVenuePriceRow($pdo, $venue_name);
}

// Close the database connection.
$pdo = null;