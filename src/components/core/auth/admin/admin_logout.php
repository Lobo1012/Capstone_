<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../auth/admin/admin.php';

// Logout the admin and redirect to the home page.
adminLogout();
redirect('../../../../../index.php');