<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/officials_validate.php';
require_once __DIR__ . '/officials.php';

// Edit officials handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = 1;
    $igp = $_POST['igp'];
    $campus_director = $_POST['campus_director'];
    $recommending_approval = $_POST['recommending_approval'];
    
    $error = updateOfficialsValidator($pdo, $igp, $campus_director, $recommending_approval, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/home.php');    
    } else {
        $success =  updateOfficials($pdo, $igp, $campus_director, $recommending_approval, $id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'The IGP and Campus Director positions have been filled by '. $igp .' and '. $campus_director .', respectively. Recommending approval: '. $recommending_approval .'. Updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Officials updated successfully!', '../../../../admin/home.php');
        } else {
            redirectWithMessage('data_error', 'Officials update failed!', '../../../../admin/home.php');
        }
    }
}

// Close the database connection.
$pdo = null;