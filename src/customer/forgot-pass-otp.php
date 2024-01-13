<?php

$title = 'Forgot Password Verify';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/verify/forgot_pass_otp.php";
require_once __DIR__ . "/../components/scripts/otp_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";