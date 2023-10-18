<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/venue.php';

// Delete venue name handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $venue_id = $_POST['delete_id'];

    try {
        // Delete the venue name.
        $success = deleteVenueName($pdo, $venue_id);

        if ($success === true) {
            redirectWithMessage('data_success', ' Venue number "'.$venue_id.'" has been deleted successfully.', '../../../../admin/manage_venue.php');
        }
    } catch(Exception $e) {
        // throw and error message if venue deletion fails.
        throw new Exception('Delete Venue Failed. Error: ' . $e->getMessage());
    }

    // Close the database connection.
    $pdo = null;
}