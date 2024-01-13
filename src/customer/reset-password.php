<?php

$title = 'Reset Password';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/customer/reset_password.php";
require_once __DIR__ . "/../components/scripts/reset_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";