<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the office is not logged in redirect to login page.
notLoggedIn('office_id', './index.php');