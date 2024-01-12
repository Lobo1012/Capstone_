<?php

$title = 'Home';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";

// Selected venue ID
if (isset($_GET['selected_venue'])) {
    $_SESSION['selected_venue'] = $_GET['selected_venue'];
} else {
    $_SESSION['selected_venue'] = null;
}

require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/customer_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/terms_and_conditions/terms_fetch_data.php";
require_once __DIR__ . "/../components/customer/header.php";
require_once __DIR__ . "/../components/customer/wrapper_open.php";
require_once __DIR__ . "/../components/customer/navbar.php";
require_once __DIR__ . "/../components/customer/calendar.php";
require_once __DIR__ . "/../components/modals/profile/customer_profile.php";
require_once __DIR__ . "/../components/modals/change_password/customer_change_pass.php";
require_once __DIR__ . "/../components/modals/terms&conditions/t&cmodal.php";
require_once __DIR__ . "/../components/modals/modal.php";
require_once __DIR__ . "/../components/core/admin/booking/booking_display.php";
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/customer/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/customer_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customer/foot.php";