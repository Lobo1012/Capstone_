<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
    <!-- Left Navbar Links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <span class="nav-link" data-widget="pushmenu" role="button" title="Menu">
                <h5><i class="bi bi-list"></i></h5>
            </span>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a href="#" class="nav-link" data-toggle="dropdown" title="Notifications">
                <i class="bi bi-bell-fill" id='notification_bell'></i>
                <span id="approverNotificationisViewedCount" class="badge badge-danger navbar-badge"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style=" max-height: 350px; overflow-x: hidden; overflow-y: scroll;" id="approverNotificationList"></div>
        </li>
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <?php if ($approver_photo !== 'N/A'): ?>
                    <img src="../../src/uploads/approver/<?= htmlspecialchars(strval($approver_id)) . '/' . htmlspecialchars($approver_photo) ?>"
                        class="user-image rounded-circle shadow" alt="Approver profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Approver profile"
                        title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($approver_firstname) . ' ' . htmlspecialchars($approver_lastname) ?>
                </span>
            </a>

            <div class="dropdown-menu">
                <button class="dropdown-item mt-1 approver profile-btn-hover" data-id="<?= $_SESSION['approver_id'] ?>">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Edit profile
                </button>
                <button class="dropdown-item mt-1 approverChangePass profile-btn-hover" data-id="<?= $_SESSION['approver_id'] ?>">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Change password
                </button>
                <button class="dropdown-item mt-1 mb-1 logout profile-logout-hover">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </button>
            </div>
        </li>
    </ul>
</nav>