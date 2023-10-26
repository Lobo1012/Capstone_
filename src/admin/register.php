<?php

$title = 'Admin Register';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/auth/header.php";

// admin register here

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";