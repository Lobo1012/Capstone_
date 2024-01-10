<?php

$title = 'Cancelled Department Bookings';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/admin_session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php"; 
require_once __DIR__ . "/../components/core/admin/booking/department_booking/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/admin_fetch_data.php";
require_once __DIR__ . "/../components/admin/header.php";
require_once __DIR__ . "/../components/admin/wrapper_open.php";
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";
require_once __DIR__ . "/../components/admin/department_cancelled.php";
require_once __DIR__ . "/../components/modals/profile/admin_profile.php";
require_once __DIR__ . "/../components/modals/change_password/admin_change_pass.php";
require_once __DIR__ . "/../components/modals/booking/booking_display.php";
require_once __DIR__ . "/../components/modals/booking/booking_delete.php";
require_once __DIR__ . "/../components/modals/booking/department/scheduling.php";
require_once __DIR__ . "/../components/modals/backup/backup.php";
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/admin/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/admin_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/admin/foot.php";