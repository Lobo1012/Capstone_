<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$departmentData = fetchDepartmentData($pdo);

$departmentId = $_SESSION['department_id'];

// Use the department ID from the session to directly access department data
$department = $departmentData[$departmentId] ?? null;

$dept_notif_id = $_SESSION['department_id'];

$dept_notifications = fetchDeptNotification($pdo, $dept_notif_id);

$dept_notif_count = count($dept_notifications);