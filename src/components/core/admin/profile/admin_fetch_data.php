<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$adminData = fetchAdminData($pdo);

$adminId = $_SESSION['admin_id'];

// Use the admin ID from the session to directly access admin data
$admin = $adminData[$adminId] ?? null;