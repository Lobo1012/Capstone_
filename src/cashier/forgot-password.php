<?php

$title = 'Forgot Password';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/approver/approver_logged_in.php";
require_once __DIR__ . "/../components/auth/header.php";
require_once __DIR__ . "/../components/auth/approver/approver_forgot_pass.php";
require_once __DIR__ . "/../components/scripts/approver_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";