<?php

$title = 'My Account';

require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/department/department_not_logged_in.php";
require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/department/header.php";
?>
<div class="wrapper">
<?php
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/department/navbar.php";
require_once __DIR__ . "/../components/department/sidebar.php";
require_once __DIR__ . "/../components/profile/department_profile.php";;
require_once __DIR__ . "/../components/modals/department/department_logout.php";
require_once __DIR__ . "/../components/modals/modal.php";;
require_once __DIR__ . "/../components/scripts/scripts.php";
require_once __DIR__ . "/../components/department/footer.php";
?>