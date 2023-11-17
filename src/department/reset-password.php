<?php

$title = 'Reset Password';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/department/department_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/department/reset_password.php";
require_once __DIR__ . "/../components/scripts/reset_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";