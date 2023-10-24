<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../auth/admin/admin.php';

// Logout the admin and redirect to the login page.
adminLogout();
redirectWithMessage('data-success', 'You logged out!', '../../../../admin/index.php');