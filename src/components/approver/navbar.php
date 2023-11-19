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
            <div class="nav-link" data-toggle="dropdown">
                <i class="bi bi-bell-fill"></i>
                <span class="badge badge-danger navbar-badge">3</span>
            </div>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <div class="dropdown-item">
                    <h3 class="dropdown-item-title">Your requests is approved</h3>
                    <p class="text-sm">Approved token: 2232bdsd3e3br3</p>
                </div>
                <div class="dropdown-divider"></div>
                <div class="dropdown-item">
                    <h3 class="dropdown-item-title">Your requests is disapproved</h3>
                    <p class="text-sm">Sorry for blahblah</p>
                </div>
                <div class="dropdown-divider"></div>
                <div class="dropdown-item">
                    <h3 class="dropdown-item-title">Your requests is approved</h3>
                    <p class="text-sm">Max 3 message only</p>
                </div>
            </div>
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
                <a class="dropdown-item mt-1 approver" data-id="<?= $_SESSION['approver_id'] ?>">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Profile Settings
                </a>
                <a class="dropdown-item mt-1 approverChangePass" data-id="<?= $_SESSION['approver_id'] ?>">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Password
                </a>
                <a class="dropdown-item mt-1 mb-1 logout">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>