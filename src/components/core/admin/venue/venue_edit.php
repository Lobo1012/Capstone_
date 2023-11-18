<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Edit venue handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['venue_id'];
    $venue = $_POST['venue_name'];
    $price = (int)$_POST['price'];
    $description = $_POST['description'];
    $photo = $_FILES['photo'];
    
    $error = venueEditValidator($pdo, $venue, $price, $description, $photo, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');    
    } else {
        $success =  updateVenue($pdo, $id, $venue, $price, $description, $photo);

        if ($success === true) {
            redirectWithMessage('data_success', 'Venue ID ' . $id . ' updated successfully!', '../../../../admin/manage_venue.php');
        } else {
            redirectWithMessage('data_error', 'Venue ID ' . $id . ' update failed!', '../../../../admin/manage_venue.php');
        }
    }
}

// Close the database connection.
$pdo = null;