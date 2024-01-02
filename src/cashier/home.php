<?php

$title = 'Dashboard';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/cashier/cashier_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/dashboard/dashboard_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/cashier_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/payment_info/gcash_fetch.php";
require_once __DIR__ . "/../components/cashier/header.php";
require_once __DIR__ . "/../components/cashier/wrapper_open.php";
require_once __DIR__ . "/../components/cashier/navbar.php";
require_once __DIR__ . "/../components/cashier/sidebar.php";
require_once __DIR__ . "/../components/cashier/dashboard.php";
require_once __DIR__ . "/../components/core/admin/booking/bookingchart_display.php";
require_once __DIR__ . "/../components/modals/profile/cashier_profile.php";
require_once __DIR__ . "/../components/modals/change_password/cashier_change_pass.php";
require_once __DIR__ . "/../components/modals/customer/customer_payment.php";
require_once __DIR__ . "/../components/modals/cashier/cashier_logout.php";
require_once __DIR__ . "/../components/modals/payment_info/payment_info_cashier.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/cashier/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/cashier_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/cashier/foot.php";