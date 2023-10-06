<?php
session_start();
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../classes/VenueCrud.php';

use Conn\Database;
use Schedule\VenueCrud;

// Function to set a message that store in session and redirect to /index.php and exit.
function redirect($message) {
    $_SESSION['message'] = $message;
    header('Location: venue.php');
    exit();
}

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $venue_name = $_POST['venue-name'];

    $pdo = new Database();
    $venue_crud = new VenueCrud($venue_name);

    // validate Venue input if no errors create venue
    if (empty($venue_name)) {
        redirect('Fill the venue name.');
    } elseif ($venue_crud->checkVenueExist()) {
        redirect('Venue name is already exists.');
    } else {
        $venue_crud->createVenueName();
        redirect('New Venue Created.');
    }
    $database = null;
}
redirect('');