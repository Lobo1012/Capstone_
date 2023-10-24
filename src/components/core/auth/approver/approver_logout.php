<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/approver.php';

// Logout the approver and redirect to the login page.
approverLogout();
redirectWithMessage('data_success', 'You logged out!', '../../../../approver/index.php');