<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Create venue handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue = $_POST['venue_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $price = (int)$_POST['price'];
    $capacity = $_POST['capacity'];
    $area = $_POST['area'];
    $amenities = $_POST['amenities'];
    $restrictions = $_POST['restrictions'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $main_photo = $_FILES['main-photo'];
    $photo_1 = $_FILES['photo-1'];
    $photo_2 = $_FILES['photo-2'];
    $photo_3 = $_FILES['photo-3'];

    $error = venueCreateValidator(
        $venue, 
        $address, 
        $phone, 
        $price, 
        $capacity, 
        $area, 
        $amenities, 
        $restrictions, 
        $description, 
        $main_photo, 
        $photo_1, 
        $photo_2, 
        $photo_3
    );

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');
    } else {
        $success = createVenue(
            $pdo, 
            $venue, 
            $address, 
            $phone, 
            $price, 
            $capacity, 
            $area, 
            $amenities, 
            $restrictions, 
            $description, 
            $status, 
            $main_photo, 
            $photo_1, 
            $photo_2, 
            $photo_3
        );
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Venue '. $venue .' has been created by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'New venue created successfully!', '../../../../admin/manage_venue.php');
        } else {
            redirectWithMessage('data_error', 'Create venue failed.', '../../../../admin/manage_venue.php');
        }
    }
}

// Close the database connection.
$pdo = null;