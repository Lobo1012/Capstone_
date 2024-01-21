<!-- Main Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
    <!-- Menu Icon -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <span class="nav-link" data-widget="pushmenu" role="button" title="Menu">
                <h5><i class="bi bi-list"></i></h5>
            </span>
        </li>
    </ul>

    <!-- Right Nav-Links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a href="#" class="nav-link" data-toggle="dropdown" title="Notifications">
                <i class="bi bi-bell-fill" id='notification_bell'></i>
                <span id="cashierNotificationisViewedCount" class="badge badge-danger navbar-badge"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style=" max-height: 350px; overflow-x: hidden; overflow-y: scroll;" id="cashierNotificationList"></div>
        </li>
    
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <?php
                // Check if cashier data exists, else logout.
                if ($cashier) {
                    $cashierId = $cashier['cashier_id'];
                    $cashierFullName = $cashier['first_name'] .' '. $cashier['last_name'];
                    $cashierPhoto = $cashier['photo'];
                    $cashierCreated = $cashier['created_at'];

                    // Output HTML with cashier data
                    echo '<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">';
                    if ($cashierPhoto !== 'N/A') {
                        echo '<img src="../../src/uploads/cashier/' . htmlspecialchars(strval($cashierId)) . '/' . htmlspecialchars($cashierPhoto) . '" class="user-image rounded-circle shadow" alt="Cashier profile" title="Profile">';
                    } else {
                        echo '<img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Cashier profile" title="Profile">';
                    }
                    echo '<span class="d-none d-md-inline ml-1 h6">' . htmlspecialchars($cashierFullName) . '</span>';
                    echo '</a>';
                } else {
                    // Clear all session variables
                    $_SESSION = [];

                    // Destroy the session cookie
                    if (ini_get("session.use_cookies")) {
                        $params = session_get_cookie_params();
                        setcookie(
                            session_name(),
                            '',
                            time() - 3600, // 30 minutes
                            $params["path"],
                            $params["domain"],
                            $params["secure"],
                            $params["httponly"]
                        );
                    }

                    // Destroy the session
                    session_destroy();

                    // Redirect to login page after destroying the session
                    header("Location: ./index.php");
                    exit();
                }
            ?>

            <div class="dropdown-menu">
                <!-- Edit Profile Button -->
                <button class="dropdown-item mt-1 cashier profile-btn-hover" data-id="<?= $_SESSION['cashier_id'] ?>">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Edit Profile
                </button>

                <!-- Change Password Button -->
                <button class="dropdown-item mt-1 cashierChangePass profile-btn-hover" data-id="<?= $_SESSION['cashier_id'] ?>">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Change Password
                </button>

                <!-- Logout Button -->
                <button class="dropdown-item mt-1 mb-1 logout profile-logout-hover">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </button>
            </div>
        </li>
    </ul>
</nav>