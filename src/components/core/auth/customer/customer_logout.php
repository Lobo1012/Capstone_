<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer.php';

// Logout the customer and redirect to the login page.
customerLogout();
redirect('../../../../customer/index.php');