<?php

$title = 'My Request';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/approval/approval.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/customer/header.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customer/navbar.php";
require_once __DIR__ . "/../components/customer/sidebar.php";
require_once __DIR__ . "/../components/customer/request_list.php";
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/modals/customer/customer_request.php";
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/customer/footer.php";
require_once __DIR__ . "/../components/customer/wrapper_close.php";
?>
</div>