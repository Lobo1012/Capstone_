<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/approval_validate.php';
require_once __DIR__ . '/approval.php';

// Create approval request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $organization = $_POST['organization'];
    $venue_name = $_POST['venue_name'];
    $event_name = $_POST['event_name'];
    $event_type = $_POST['event_type'];
    $description = $_POST['description'];
    $event_started = $_POST['event_started'];
    $event_ended = $_POST['event_ended'];
    $selectedEquipments = $_POST['equipments'] ?? 'N/A';
    if ($selectedEquipments !== 'N/A') {
        $serialized_equipments = serializeSelectedEquipments($selectedEquipments);
    } else {
        $serializedEquipments = 'N/A';
    }
    $department_id = (int)$_SESSION['department_id'];

    $error = approvalValidate(
        $pdo,
        $department_id,
        $event_name,
        $organization,
        $description,
        $venue_name,
        $event_started,
        $event_ended
    );

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../../department/request.php');
    } else {
        $success = createDepartmentRequest(
            $pdo, $department_id,
            $event_name,
            $organization,
            $description,
            $event_type,
            $venue_name,
            $event_started,
            $event_ended,
            $serializedEquipments
        );

        if ($success === true) {
            $user = getDepartmentName($pdo, $department_id);
            $department = getDepartmentType($pdo, $department_id);
            // Insert notification into approver the database
            $notification_type = "department request";
            $notification_message = "New event reservation request by". ' ' .$user. ' ' ."from". ' ' .$department. '.';
            insertApproverNotification($pdo, $notification_type, $notification_message);

            // Insert admin notification into the database
            $notif_type = $notification_type;
            $notif_message = $notification_message;
            insertAdminNotification($pdo, $notif_type, $notif_message);

            // History
            $role = 'Department';
            $message = 'Department booking request for '. $venue_name .' made by ' . $user .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Request Sent!', '../../../../../department/request.php');
        } else {
            redirectWithMessage('data_error', 'Request failed.', '../../../../../department/request.php');
        }
    }
}

// Close the database connection.
$pdo = null;