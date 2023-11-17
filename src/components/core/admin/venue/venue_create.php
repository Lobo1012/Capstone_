<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Create venue handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue = $_POST['venue_name'];
    $price = (int)$_POST['price'];
    $description = $_POST['description'];
    $photo = $_FILES['photo'];

    $error = venueCreateValidator($pdo, $venue, $price, $description, $photo);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');
    } else {
        $success = createVenue($pdo, $venue, $price, $description, $photo);
            
        if ($success === true) {
            redirectWithMessage('data_success', 'New venue created successfully!', '../../../../admin/manage_venue.php');
        } else {
            redirectWithMessage('data_error', 'Create venue failed.', '../../../../admin/manage_venue.php');
        }
    }
}

// Close the database connection.
$pdo = null;