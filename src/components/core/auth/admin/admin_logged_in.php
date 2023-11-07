<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the admin is logged in redirect to home.
loggedIn('admin_id', './home.php');