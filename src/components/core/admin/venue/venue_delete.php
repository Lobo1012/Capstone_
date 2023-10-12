<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/venue.php';

// Delete customer handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user id from the form.
    $venue_id = $_POST['delete_id'];

    // Delete the user.
    $success = deleteVenueName($pdo, $venue_id);
    if ($success) {
        $_SESSION['success'] = 'Venue Deleted Successfully!';
        header('location: ../../../../admin/manage_venue.php');
    }else{
    $_SESSION['error'] = 'Venue Deletion Failed!';
        header('location: ../../../../admin/manage_venue.php');
    }
    // Close the database connection.
    $pdo = null;
}