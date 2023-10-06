<?php

$title = 'My Bookings';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/customer/header.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/customer/navbar.php";
require_once __DIR__ . "/../components/customer/sidebar.php";
require_once __DIR__ . "/../components/profile/customer_profile.php";;
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/modals/modal.php";;
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/customer/footer.php";
?>