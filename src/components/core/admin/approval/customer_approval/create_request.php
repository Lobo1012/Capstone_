<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/approval_validate.php';
require_once __DIR__ . '/approval.php';

// Create approval request handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];
    $venuePrice = getVenuePriceByName($pdo, $venue_name);
    $selectedEquipments = $_POST['equipments'] ?? 'N/A';
    if ($selectedEquipments !== 'N/A') {
        $serialized_equipments = serializeSelectedEquipments($selectedEquipments);
    } else {
        $serializedEquipments = 'N/A';
    }
    $equipmentTotalPrice = (float) $_POST['equipment_price'] ?? 0;
    $eventStartedTime = strtotime($_POST['event_started']);
    $eventEndedTime = strtotime($_POST['event_ended']);
    $event_duration = calculateVenueRentalDuration($eventStartedTime, $eventEndedTime);
    $venueRentalFee = $event_duration * $venuePrice;
    $totalPayment = $venueRentalFee + (float) $equipmentTotalPrice;
    $customer_id = (int)$_SESSION['customer_id'];

    $error = approvalValidate(
        $pdo,
        $customer_id,
        $event_name,
        $organization,
        $description,
        $venue_name,
        $event_started,
        $event_ended
    );

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../customer/request.php');
    } else {
        $success = createCustomerRequest(
            $pdo,
            $customer_id,
            $event_name,
            $organization,
            $description,
            $event_type,
            $venue_name,
            $event_started,
            $event_ended,
            $event_duration,
            $venueRentalFee,
            $serializedEquipments,
            $equipmentTotalPrice,
            $totalPayment
        );

        if ($success === true) {
            $user = getCustomerName($pdo, $customer_id);
            // Insert notification into approver the database
            $notification_type = "customer request";
            $notification_message = "New event reservation request from". ' ' .$user. ".";
            insertApproverNotification($pdo, $notification_type, $notification_message);
            insertCashierNotification($pdo, $notification_type, $notification_message);
            $notif_type = $notification_type;
            $notif_message = $notification_message;
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Customer';
            $message = 'Customer booking request for '. $venue_name .' made by ' . $user .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Request sent!', '../../../../../customer/request.php');
        } else {
            redirectWithMessage('data_error', 'Request failed.', '../../../../../customer/request.php');
        }
    }

}

// Close the database connection.
$pdo = null;