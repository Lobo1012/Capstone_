<?php

$title = 'My Bookings';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/department/department_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/booking/department/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/equipments/equipments.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/department_fetch_data.php";
require_once __DIR__ . "/../components/department/header.php";
require_once __DIR__ . "/../components/department/wrapper_open.php";
require_once __DIR__ . "/../components/department/navbar.php";
require_once __DIR__ . "/../components/department/sidebar.php";
require_once __DIR__ . "/../components/department/book.php";
require_once __DIR__ . "/../components/modals/profile/department_profile.php";
require_once __DIR__ . "/../components/modals/change_password/department_change_pass.php";
require_once __DIR__ . "/../components/modals/department/approved_token.php";
require_once __DIR__ . "/../components/modals/booking/department/booking_display.php";
require_once __DIR__ . "/../components/modals/booking/department/booking_edit.php";
require_once __DIR__ . "/../components/modals/booking/department/booking_confirm.php";
require_once __DIR__ . "/../components/modals/department/department_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/department/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/dept_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/department/foot.php";