<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/office.php';

// Logout the office and redirect to the home page.
officeLogout();
redirect('../../../../../index.php');