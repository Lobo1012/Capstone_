<?php

$title = 'My Bookings';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/booking/customer/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/core/admin/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/core/admin/equipments/equipments.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/customer_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/payment_info/gcash_fetch.php";
require_once __DIR__ . "/../components/customer/header.php";
require_once __DIR__ . "/../components/customer/wrapper_open.php";
require_once __DIR__ . "/../components/customer/navbar.php";
require_once __DIR__ . "/../components/customer/sidebar.php";
require_once __DIR__ . "/../components/customer/book.php";
require_once __DIR__ . "/../components/modals/profile/customer_profile.php";
require_once __DIR__ . "/../components/modals/change_password/customer_change_pass.php";
require_once __DIR__ . "/../components/modals/customer/approved_token.php";
require_once __DIR__ . "/../components/modals/booking/customer/booking_display.php";
require_once __DIR__ . "/../components/modals/booking/customer/booking_edit.php";
require_once __DIR__ . "/../components/modals/booking/customer/booking_paymentOption.php";
require_once __DIR__ . "/../components/modals/booking/customer/booking_info.php";
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/customer/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/customer_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customer/foot.php";