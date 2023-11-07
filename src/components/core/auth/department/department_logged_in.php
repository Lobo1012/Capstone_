<?php

require_once __DIR__ . '/../../functions/is_logged_in.php';

// If the customer is logged in redirect to home page.
loggedIn('department_id', './home.php');