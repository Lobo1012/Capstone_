<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the department is not logged in redirect to login page.
notLoggedIn('department_id', './index.php');