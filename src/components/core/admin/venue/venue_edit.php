<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['venue_id'];
    $venue = $_POST['venue_name'];
    $price = (float)$_POST['price'];
    
    if ($error = validateFields($venue, $price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }

    if ($error = validateUpdateEmail($pdo, $id, $venue)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }

    if ($error = validatePrice($price)) {
        redirectWithMessage('data_error', $error, '../../../../admin/manage_venue.php');
    }
        
    if (updateVenue($pdo, $id, $venue, $price)) {
        redirectWithMessage('data_success', 'Venue ID ' . $id . ' updated successfully!', '../../../../admin/manage_venue.php');
    }

    // Close the database connection.
    $pdo = null;
}