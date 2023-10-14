<?php

$title = 'Forgot Password';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/customer/customer_logged_in.php";
require_once __DIR__ . "/../Database/conn.php";
require_once __DIR__ . "/../components/auth/head.php";

require_once __DIR__ . "/../components/auth/customer/customer_forgot_pass.php";

require_once __DIR__ . "/../components/scripts/scripts.php";

require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/auth/foot.php";