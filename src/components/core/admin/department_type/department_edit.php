<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Edit department type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['dept-id'];
    $dept_name = $_POST['department'];
    
    $error = deptTypeEditValidator($pdo, $dept_name, $id);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/department.php');    
    } else {
        $success = updateDepartmentType($pdo, $dept_name, $id);

        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Department ID '. $id .' has been updated by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'Department ID ' . $id . ' updated successfully!', '../../../../admin/department.php');
        } else {
            redirectWithMessage('data_error', 'Department ' . $id . ' update failed!', '../../../../admin/department.php');
        }
    }
}

// Close the database connection.
$pdo = null;