<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/cashier.php';

// Logout the cashier and redirect to the login page.
cashierLogout();
redirect('../../../../cashier/index.php');