<?php

$title = 'Home';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customers/header.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/customers/navbar.php";
require_once __DIR__ . "/../components/customers/sidebar.php";
require_once __DIR__ . "/../components/customers/calendar.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/core/admin/booking/booking_display.php";
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/customers/footer.php";
require_once __DIR__ . "/../components/customers/wrapper_close.php";
?>
</div>