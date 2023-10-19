<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['venue_id'];
    $venue_name = $_POST['venue_name'];
    
    // Validate venue input and check for editVenue errors.
    $error = venueValidate($pdo, $id, $venue_name);

    if ($error > 0) {
        // Redirect to the Venue page with an error message.
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');
                
    } else {
        try {
            // Attempt to update the venue name if validation passes.
            $success = updateVenue($pdo, $id, $venue_name);

            if ($success === true) {
                // Redirect to the manage venue page after successful edit the venue.
                redirectWithMessage('data_success', ' Venue number "'.$id.'" has been updated successfully.', '../../../../admin/manage_venue.php');
                
            }
        } catch(Exception $e) {
            // throw and error message if editVenue fails.
            throw new Exception('Update Venue Failed. Error: ' . $e->getMessage());
        }
    }

    // Close the database connection.
    $pdo = null;
}