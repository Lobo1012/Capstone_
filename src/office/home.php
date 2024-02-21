<?php

$title = 'Home';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/admin/booking/select_booking.php";
require_once __DIR__ . "/../components/core/auth/office/office_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/office_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/terms_and_conditions/terms_fetch_data.php";
require_once __DIR__ . "/../components/office/header.php";
require_once __DIR__ . "/../components/office/wrapper_open.php";
require_once __DIR__ . "/../components/office/navbar.php";
require_once __DIR__ . "/../components/office/calendar.php";
require_once __DIR__ . "/../components/modals/profile/office_profile.php";
require_once __DIR__ . "/../components/modals/change_password/office_change_pass.php";
require_once __DIR__ . "/../components/modals/terms&conditions/t&cmodal.php";
require_once __DIR__ . "/../components/modals/modal.php";
require_once __DIR__ . "/../components/core/admin/booking/booking_display.php";
require_once __DIR__ . "/../components/modals/office/office_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/office/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/dept_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/office/foot.php";