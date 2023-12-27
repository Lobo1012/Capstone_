<?php

require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/../../history/history.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $approve_token = $_POST['approve_token'];
    $departmentRequest = getAllDepartmentRequestsByApproveToken($pdo, $approve_token);

    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), "../../../../../department/booking.php");
    } else {
        if (empty($id)) {
            // Iterate over the department request and create a booking for each one
            foreach ($departmentRequest as $departmentRequest) {
                $departmentRequest_id = (int)$departmentRequest['request_id'];
                $department_id = (int)$departmentRequest['department_id'];
                $reference_number = generate_reference_number($pdo);
            
                // Create a booking for the department request
                $success = createBooking($pdo, $departmentRequest_id, $department_id, $reference_number);
            
                if ($success === true) {
                    // Delete the approve token column value of the department request
                    deleteApproveToken($pdo, $departmentRequest_id);
                    $department = getDepartmentType($pdo, $department_id);
                    $user = getDepartmentName($pdo, $department_id);

                    // Insert admin notification into the database
                    $notif_type = "department booking";
                    $notif_message = "New booking has been added by". ' ' .$user. ' ' ."from". ' ' .$department. '.';
                    insertAdminNotification($pdo, $notif_type, $notif_message);

                    // History
                    $role = 'Department';
                    $message = 'A new booking has been created by department head '. $user.'.';
                    insertHistory($pdo, $role, $message);

                    // Redirect to the booking page after successful book a schedule.
                    redirectWithMessage('data_success', 'Booking Added Successfully!', "../../../../../department/booking.php");
                } else {
                    redirectWithMessage('data_error', 'Booking failed.', "../../../../../department/booking.php");
                }
            }
        }
    }

}

// Close the database connection.
$pdo = null;