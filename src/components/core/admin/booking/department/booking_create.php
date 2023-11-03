<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/../../../functions/redirect.php';
require_once __DIR__ . '/booking_validate.php';
require_once __DIR__ . '/booking.php';

// Create booking form handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
        // Get the approval token from the POST request.
    $approve_token = $_POST['approve_token'];
    $departmentRequest = getAllDepartmentRequestsByApproveToken($pdo, $approve_token);

    // Validate the approval token.
    $error = approvalTokenValidate($pdo, $approve_token);

    if ($error > 0) {
        // Redirect to the booking page with an error message.
        redirectWithMessage('data_error', strval($error), "../../../../../department/booking.php");
    } else {
        if (empty($id)) {
            
            try {
                // Iterate over the department request and create a booking for each one
                foreach ($departmentRequest as $departmentRequest) {
                    $departmentRequest_id = (int)$departmentRequest['request_id'];
                    $department_id = (int)$departmentRequest['department_id'];
                
                    // Create a booking for the department request
                    $success = createBooking($pdo, $departmentRequest_id, $department_id);
                
                    if ($success === true) {
                        // Delete the approve token column value of the department request
                        deleteApproveToken($pdo, $departmentRequest_id);
                        // Redirect to the booking page after successful book a schedule.
                        redirectWithMessage('data_success', 'Booked Successfully!', "../../../../../department/booking.php");
                    }
                }
            } catch(Exception $e) {
                // throw and error message if the booking fails.
                throw new Exception('Booking failed. error: ' . $e->getMessage());
            }
        }
    }

    // Close the database connection.
    $pdo = null;
}

