<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Register venue form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue_name = $_POST['venue_name'];
    $price = $_POST['price'];

    // Validate venue input and check for venue creation errors.
    $error = venueCreateValidate($pdo, $venue_name);

    if ($error > 0) {
        // Redirect to the venue creation page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');
    } else {
        try {
            // Attempt to add the venue if validation passes.
            $success = createVenueName($pdo, $venue_name, $price);
            
            if ($success === true) {
                // Redirect to the manage venue page after successful venue creation.
                redirectWithMessage('data_success', 'New Venue "'.$venue_name.'" has been created successfully!', '../../../../admin/manage_venue.php');
            }
        } catch(Exception $e) {
            // throw and error message if venue creation fails.
            throw new Exception('Create Venue Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}