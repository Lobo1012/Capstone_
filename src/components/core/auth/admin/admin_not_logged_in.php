<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the admin is logged in redirect to login.
notLoggedIn('admin_id', './index.php');