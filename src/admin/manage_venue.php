<?php

$title = 'Manage Venue';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/admin/header.php";

require_once __DIR__ . "/../components/admin/wrapper_open.php";
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";

require_once __DIR__ . "/../components/admin/venue_lists.php";

require_once __DIR__ . "/../components/modals/admin/admin_logout.php";

// venue list modal here
require_once __DIR__ . "/../components/modals/venue/venue_add.php";
require_once __DIR__ . "/../components/modals/venue/venue_delete.php";
require_once __DIR__ . "/../components/modals/venue/venue_edit.php";
require_once __DIR__ . "/../components/modals/profile/admin_profile.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/admin/wrapper_close.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/admin/foot.php";