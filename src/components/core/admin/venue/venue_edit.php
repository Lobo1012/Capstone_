<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/venue_validate.php';
require_once __DIR__ . '/venue.php';

// Edit venue handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['venue_id'];
    $venue = $_POST['venue_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $price = (int)$_POST['price'];
    $capacity = $_POST['capacity'];
    $area = $_POST['area'];
    $amenities = $_POST['amenities'];
    $restrictions = $_POST['restrictions'];
    $description = $_POST['description'];
    $main_photo = $_FILES['edit-main-photo'];
    $photo_1 = $_FILES['edit-photo-1'];
    $photo_2 = $_FILES['edit-photo-2'];
    $photo_3 = $_FILES['edit-photo-3'];

    if (empty($_POST['status'])) {
        $status = null;
    } else {
        $status = $_POST['status'];
    }
    
    $error = venueEditValidator(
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
        $main_photo, 
        $photo_1, 
        $photo_2, 
        $photo_3, 
        $id
    );

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/manage_venue.php');    
    } else {
        $success =  updateVenue(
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
            ($status !== null) ? $status : '',
            $main_photo, 
            $photo_1, 
            $photo_2, 
            $photo_3, 
            $id
        );

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Venue ID '. $id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Venue ID ' . $id . ' updated successfully!', '../../../../admin/manage_venue.php');
        } else {
            redirectWithMessage('data_error', 'Venue ID ' . $id . ' update failed!', '../../../../admin/manage_venue.php');
        }
    }
}

// Close the database connection.
$pdo = null;