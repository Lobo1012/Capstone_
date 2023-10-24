<<<<<<< HEAD:src/admin/booking-list.php
<?php

$title = 'Booking List';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/booking/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/admin/head.php";

require_once __DIR__ . "/../components/admin/wrapper_open.php";
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";

require_once __DIR__ . "/../components/admin/booking_list.php";
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";
require_once __DIR__ . "/../components/modals/modal.php";
require_once __DIR__ . "/../components/admin/footer.php";
require_once __DIR__ . "/../components/admin/wrapper_close.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
=======
<?php

$title = 'Bookings';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/booking/booking.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/admin/head.php";

require_once __DIR__ . "/../components/admin/wrapper_open.php";
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";
require_once __DIR__ . "/../components/admin/bookings.php";
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";
require_once __DIR__ . "/../components/modals/modal.php";
require_once __DIR__ . "/../components/admin/footer.php";
require_once __DIR__ . "/../components/admin/wrapper_close.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
>>>>>>> parent of e8cf8ab (folder, file, code rename and fixes.):src/admin/bookings.php
require_once __DIR__ . "/../components/admin/foot.php";