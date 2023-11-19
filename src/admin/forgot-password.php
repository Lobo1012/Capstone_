<?php

$title = 'Forgot Password';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/admin_session.php";
require_once __DIR__ . "/../components/core/auth/admin/admin_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/admin/admin_forgot_pass.php";
require_once __DIR__ . "/../components/scripts/auth_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";