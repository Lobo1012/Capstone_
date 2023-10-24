<?php

$title = 'Event Types';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/admin/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/admin/head.php";

require_once __DIR__ . "/../components/admin/wrapper_open.php";
require_once __DIR__ . "/../components/admin/navbar.php";
require_once __DIR__ . "/../components/admin/sidebar.php";

<<<<<<< HEAD:src/admin/event-types.php
require_once __DIR__ . "/../components/admin/event_types.php";
=======
require_once __DIR__ . "/../components/admin/eventTypes.php";

>>>>>>> parent of e8cf8ab (folder, file, code rename and fixes.):src/admin/eventTypes.php
require_once __DIR__ . "/../components/modals/admin/admin_logout.php";

// Event type list modal here
require_once __DIR__ . "/../components/modals/eventTypes/eventTypes.php";
require_once __DIR__ . "/../components/admin/footer.php";
require_once __DIR__ . "/../components/admin/wrapper_close.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/admin/foot.php";