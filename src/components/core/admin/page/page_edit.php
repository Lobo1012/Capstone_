<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/page_validate.php';
require_once __DIR__ . '/page.php';

// Edit page handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand-name'];
    $title = $_POST['title'];
    $hero = $_POST['hero'];
    $about = $_POST['about'];
    $photo = $_FILES['logo'];

    $error = editPageValidator($pdo, $brand, $title, $hero, $about, $photo);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/pages.php');
    } else {
        $success = updatePage($pdo, $brand, $title, $hero, $about, $photo);

        if ($success === true) {
            redirectWithMessage('data_success', 'Page updated successfully!', '../../../../admin/pages.php');
        } else {
            redirectWithMessage('data_error', 'Page update failed', '../../../../admin/pages.php');
        }
    }
}

// Close the database connection.
$pdo = null;