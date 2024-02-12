<?php

$title = 'Maya Checkout';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../components/maya/header.php";
require_once __DIR__ . "/../components/maya/wrapper_open.php";
require_once __DIR__ . "/../components/maya/maya.php";
// require_once __DIR__ . "/../components/api/maya.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/maya/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/maya_checkout.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/maya/foot.php";