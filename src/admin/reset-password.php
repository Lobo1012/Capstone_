<?php

$title = 'Forgot Password';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/admin_session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/scripts/reset_scripts.php";
require_once __DIR__ . "/../components/auth/admin/reset_password.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";