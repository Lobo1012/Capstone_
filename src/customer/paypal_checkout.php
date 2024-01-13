<?php

$title = 'Paypal Checkout';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../components/paypal/header.php";
require_once __DIR__ . "/../components/paypal/wrapper_open.php";
require_once __DIR__ . "/../components/paypal/paypal.php";
require_once __DIR__ . "/../components/api/paypal.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/paypal/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/paypal_checkout.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/paypal/foot.php";