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

require_once __DIR__ . "/../components/core/auth/department/department_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/department_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/terms_and_conditions/terms_fetch_data.php";
require_once __DIR__ . "/../components/department/header.php";
require_once __DIR__ . "/../components/department/wrapper_open.php";
require_once __DIR__ . "/../components/department/navbar.php";
require_once __DIR__ . "/../components/department/calendar.php";
require_once __DIR__ . "/../components/modals/profile/department_profile.php";
require_once __DIR__ . "/../components/modals/change_password/department_change_pass.php";
require_once __DIR__ . "/../components/modals/terms&conditions/t&cmodal.php";
require_once __DIR__ . "/../components/modals/modal.php";
require_once __DIR__ . "/../components/core/admin/booking/booking_display.php";
require_once __DIR__ . "/../components/modals/department/department_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/department/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/dept_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/department/foot.php";