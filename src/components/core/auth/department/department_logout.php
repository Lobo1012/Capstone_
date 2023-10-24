<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/department.php';

// Logout the department and redirect to the login page.
departmentLogout();
redirectWithMessage('data_success', 'You logged out!', '../../../../department/index.php');