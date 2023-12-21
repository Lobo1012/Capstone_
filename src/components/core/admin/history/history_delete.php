<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../history/history.php';

// Delete history handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $history_id = (int)$_POST['delete-id'];

    $success = deleteHistory($pdo, $history_id);

    if ($success === true) {
        redirectWithMessage('data_success', 'History deleted!', '../../../../admin/history.php');
    } else {
        redirectWithMessage('data_error', 'History delete failed.', '../../../../admin/history.php');
    }
}

// Close the database connection.
$pdo = null;