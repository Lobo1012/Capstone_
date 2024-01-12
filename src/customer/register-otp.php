<?php

$title = 'Verify Account';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";

// Selected venue ID
if (isset($_GET['selected_venue'])) {
    $_SESSION['selected_venue'] = $_GET['selected_venue'];
} else {
    $_SESSION['selected_venue'] = null;
}

require_once __DIR__ . "/../components/core/auth/customer/customer_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/verify/register_otp.php";
require_once __DIR__ . "/../components/scripts/otp_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";