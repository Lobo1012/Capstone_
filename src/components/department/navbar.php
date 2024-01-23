<!-- Navbar -->
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
        <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        <a href="../department/home.php" class="navbar-brand">
            <?php if ($page_photo !== 'N/A'): ?>
                <img src="../uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
            <?php else: ?>
                <img src="../assets/image/profile.jpg" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
            <?php endif; ?>
            <span class="brand-text font-weight-light"><?= htmlspecialchars($page_brand) ?></span>
        </a>

        <div class="collapse navbar-collapse order-3 justify-content-md-center" id="navbarCollapse">
            <!-- Left navbar links -->
                <ul class="navbar-nav ml-2">
                    <li class="nav-item active">
                        <a href="../department/home.php" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="../department/schedules.php" class="nav-link">Schedules</a>
                    </li>

                    <li class="nav-item">
                        <a href="../department/venues.php" class="nav-link">Venues</a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">My Bookings</a>
                        <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                            <li><a href="../department/bookings.php" class="dropdown-item">Scheduled </a></li>
                            <li><a href="../department/bookings_pending.php" class="dropdown-item">Completed</a></li>
                            <li><a href="../department/bookings_cancelled.php" class="dropdown-item">Cancelled</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Right navbar links -->
    <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a href="#" class="nav-link" data-toggle="dropdown" title="Notifications">
                <i class="bi bi-bell-fill" id='notification_bell'></i>
                <span id="deptNotificationCount" class="badge badge-danger navbar-badge"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style=" max-height: 350px; overflow-x: hidden; overflow-y: scroll;" id="deptNotificationList"></div>
        </li>
    
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <?php
                // Check if department data exists
                if ($department) {
                    $departmentId = $department['department_id'];
                    $departmentFullName = $department['first_name'] .' '. $department['last_name'];
                    $departmentPhoto = $department['photo'];
                    $departmentCreated = $department['created_at'];

                    // Output HTML with department data
                    echo '<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">';
                    if ($departmentPhoto !== 'N/A') {
                        echo '<img src="../../src/uploads/department/' . htmlspecialchars(strval($departmentId)) . '/' . htmlspecialchars($departmentPhoto) . '" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">';
                    } else {
                        echo '<img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">';
                    }
                    echo '<span class="d-none d-md-inline ml-1 h6">' . htmlspecialchars($departmentFullName) . '</span>';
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
                    <button class="dropdown-item mt-1 department profile-btn-hover" data-id="<?= $_SESSION['department_id'] ?>">
                        <i class="drop-icon bi bi-person-fill mr-2"></i>Edit Profile
                    </button>
                    <button class="dropdown-item mt-1 departmentChangePass profile-btn-hover" data-id="<?= $_SESSION['department_id'] ?>">
                        <i class="drop-icon bi bi-key-fill mr-2"></i>Change Password
                    </button>
                    <button class="dropdown-item mt-1 mb-1 logout profile-logout-hover">
                        <i class="drop-icon bi bi-power mr-2"></i>Logout
                    </button>
                </div>
            </li>
        </ul>
    </div>
</nav>