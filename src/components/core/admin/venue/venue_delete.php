<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/venue.php';

// Delete venue handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['delete-id'];

    $success = deleteVenueName($pdo, $id);

    if ($success === true) {
        // History
        $role = 'Admin';
        $message = 'Venue ID '. $id .' has been deleted by '. $_SESSION['username'] .'.';
        insertHistory($pdo, $role, $message);

        redirectWithMessage('data_success', 'Venue ID ' . $id . ' deleted successfully!', '../../../../admin/manage_venue.php');
    } else {
        redirectWithMessage('data_success', 'Venue ID ' . $id . ' delete failed', '../../../../admin/manage_venue.php');
    }
}

// Close the database connection.
$pdo = null;