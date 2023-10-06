
<?php

$title = 'Admin | Home';

require_once __DIR__ . "/../components/core/functions/session.php"; 
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/customer/customer.php";
require_once __DIR__ . "/../components/admin/header.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";
require_once __DIR__ . "/../components/accounts/customer_manage.php";
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";
require_once __DIR__ . "/../components/modals/customer/customer_edit.php";
require_once __DIR__ . "/../components/modals/customer/customer_delete.php";
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/admin/footer.php";
?>
</div>