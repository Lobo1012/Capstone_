<?php

$title = 'Department Rejected Requests';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";
require_once __DIR__ . "/../components/core/auth/approver/approver_not_logged_in.php";
require_once __DIR__ . "/../components/core/admin/approval/department_approval/approval.php";
require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/profile/profile.php";
require_once __DIR__ . "/../components/core/admin/profile/approver_fetch_data.php";
require_once __DIR__ . "/../components/approver/header.php";
require_once __DIR__ . "/../components/approver/wrapper_open.php";
require_once __DIR__ . "/../components/approver/navbar.php";
require_once __DIR__ . "/../components/approver/sidebar.php";
require_once __DIR__ . "/../components/approver/department_requests/rejected_requests.php";
require_once __DIR__ . "/../components/modals/profile/approver_profile.php";
require_once __DIR__ . "/../components/modals/change_password/approver_change_pass.php";
require_once __DIR__ . "/../components/modals/approver/approver_logout.php";
require_once __DIR__ . "/../components/modals/approver/department_approval.php";
require_once __DIR__ . "/../components/footer/footer.php";
require_once __DIR__ . "/../components/approver/wrapper_close.php";
require_once __DIR__ . "/../components/scripts/approver_scripts.php";
require_once __DIR__ . "/../components/alerts/alerts.php";
require_once __DIR__ . "/../components/approver/foot.php";