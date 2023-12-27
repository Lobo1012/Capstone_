<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../admin/history/history.php';
require_once __DIR__ . '/department_validate.php';
require_once __DIR__ . '/department.php';

// Create department type handler.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept_name = $_POST['department'];

    $error = deptTypeCreateValidator($pdo, $dept_name);

    if ($error > 0) {
        redirectWithMessage('data_error', strval($error), '../../../../admin/department.php');
    } else {
        $success = createDepartmentType($pdo, $dept_name);
            
        if ($success === true) {
            // History
            $role = 'Admin';
            $message = 'Department '. $dept_name .' has been created by '. $_SESSION['username'] .'.';
            insertHistory($pdo, $role, $message);

            redirectWithMessage('data_success', 'New department created successfully!', '../../../../admin/department.php');
        } else {
            redirectWithMessage('data_error', 'Create department failed.', '../../../../admin/department.php');
        }
    }
}

// Close the database connection.
$pdo = null;