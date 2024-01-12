<?php

$title = 'Venue Details';

require_once __DIR__ . "/../database/conn.php";
require_once __DIR__ . "/../components/core/functions/session.php";

// Selected venue ID
if (isset($_GET['selected_venue'])) {
    $_SESSION['selected_venue'] = $_GET['selected_venue'];
}

require_once __DIR__ . "/../components/core/admin/page/page.php";
require_once __DIR__ . "/../components/core/admin/page/page_fetch_data.php";
require_once __DIR__ . "/../components/core/admin/venue/venue.php";
require_once __DIR__ . "/../components/header/header.php";
require_once __DIR__ . "/../components/venue/wrapper_open.php";
require_once __DIR__ . "/../components/gallery/navbar.php";
require_once __DIR__ . "/../components/gallery/gallery.php";
require_once __DIR__ . "/../components/gallery/footer.php";
require_once __DIR__ . "/../components/venue/wrapper_open.php";
require_once __DIR__ . "/../components/scripts/landing_scripts.php";