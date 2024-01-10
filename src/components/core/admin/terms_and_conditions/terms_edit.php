<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/terms_validate.php';
require_once __DIR__ . '/terms.php';

// Update terms and conditions handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $term_1 = $_POST['term-1'];
    $term_2 = $_POST['term-2'];
    $term_3 = $_POST['term-3'];
    $term_4 = $_POST['term-4'];
    $term_5 = $_POST['term-5'];
    $term_6 = $_POST['term-6'];

    $error = editTermsAndConditionsValidator($pdo, $term_1, $term_2, $term_3, $term_4, $term_5, $term_6);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/terms_and_conditions.php');
    } else {
        $success = updateTermsAndConditions($pdo, $term_1, $term_2, $term_3, $term_4, $term_5, $term_6);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Terms and conditions has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Terms and conditions updated successfully!', '../../../../admin/terms_and_conditions.php');
        } else {
            redirectWithMessage('data_error', 'Terms and conditions update failed', '../../../../admin/terms_and_conditions.php');
        }
    }
}

// Close the database connection.
$pdo = null;