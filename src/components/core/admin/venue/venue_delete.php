<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue.php';

// Delete venue name handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['delete-id'];

    if (deleteVenueName($pdo, $id)) {
        redirectWithMessage('data_success', 'Venue ID "' . $id . '" deleted successfully!', '../../../../admin/manage_venue.php');
    }

    // Close the database connection.
    $pdo = null;
}