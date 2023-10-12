<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Register venue form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue_name = $_POST['venue_name'];

    // Validate venue input and check for venue creation errors.
    $error = venueValidate($pdo, $venue_name);

    if ($error > 0) {
        // Redirect to the venue creation page with an error message.
        $_SESSION['error'] = 'Venue Create Error!';
        header('location: ../../../../admin/manage_venue.php');
    } else {
        try {
            // Attempt to add the venue if validation passes.
            $success = creatVenueName($pdo, $venue_name);
            if ($success === true) {
                // Redirect to the manage venue page after successful venue creation.
                $_SESSION['success'] = 'Venue Added Successfully!';
                header('location: ../../../../admin/manage_venue.php');
                
            }
        } catch(Exception $e) {
            // throw and error message if venue creation fails.
            throw new Exception('addVenue Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}