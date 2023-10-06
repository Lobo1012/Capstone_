<?php

$title = 'Home';

require_once __DIR__ . "/../components/core/functions/session.php"; 
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/admin/header.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";
require_once __DIR__ . "/../components/admin/calendar.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";
require_once __DIR__ . "/../components/core/admin/booking/booking_display.php";
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/admin/footer.php";

?>
</div>