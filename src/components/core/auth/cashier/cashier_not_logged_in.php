<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the cashier is not logged in redirect to login page.
notLoggedIn('cashier_id', './index.php');