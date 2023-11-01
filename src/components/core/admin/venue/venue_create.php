<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Register venue form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue = $_POST['venue_name'];
    $price = (float)$_POST['price'];

    if ($error = validateFields($venue, $price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }

    if ($error = validateCreateVenue($pdo, $venue)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }

    if ($error = validatePrice($price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }
        
    if (createVenue($pdo, $venue, $price)) {
        redirectWithMessage('data_success', 'New Venue "' . $venue . '" created successfully!', '../../../../admin/manage_venue.php');
    }

    // Close the database connection.
    $pdo = null;
}