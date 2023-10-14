<?php

$title = 'My Bookings';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_not_logged_in.php";
require_once __DIR__ . "/../Database/conn.php";
require_once __DIR__ . "/../components/core/admin/booking/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/customer/head.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customer/wrapper_open.php";
require_once __DIR__ . "/../components/customer/navbar.php";
require_once __DIR__ . "/../components/customer/sidebar.php";
require_once __DIR__ . "/../components/customer/book.php";
require_once __DIR__ . "/../components/modals/customer/customer_logout.php";
require_once __DIR__ . "/../components/modals/customer/customer_booking.php";
require_once __DIR__ . "/../components/customer/footer.php";
require_once __DIR__ . "/../components/customer/wrapper_close.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/customer/foot.php";