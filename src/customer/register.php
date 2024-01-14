<?php

$title = 'Register';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_logged_in.php";
require_once __DIR__ . "/../components/core/admin/terms_and_conditions/terms_fetch_data.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/customer/customer_register.php";
require_once __DIR__ . "/../components/modals/terms&conditions/t&cmodal.php";
require_once __DIR__ . "/../components/scripts/auth_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";