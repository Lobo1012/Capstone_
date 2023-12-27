<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/profile.php';

$approverData = fetchApproverData($pdo);

$approverId = $_SESSION['approver_id'];

// Use the approver ID from the session to directly access approver data
$approver = $approverData[$approverId] ?? null;