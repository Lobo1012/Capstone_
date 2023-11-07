<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the customer is not logged in redirect to login page.
notLoggedIn('approver_id', './index.php');