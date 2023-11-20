<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
    <!-- Left navbar links -->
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
                <i class="bi bi-bell-fill" id='notification_bell'></i>
                <span id="deptNotificationCount" class="badge badge-danger navbar-badge" ></span>
            </div>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right"
                style=" max-height: 350px; overflow-x: hidden; verflow-y: scroll;" id="deptNotificationList">
            </div>
        </li>
    
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <?php if ($department_photo !== 'N/A'): ?>
                    <img src="../../src/uploads/department/<?= htmlspecialchars(strval($department_id)) . '/' . htmlspecialchars($department_photo) ?>"
                        class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Department profile"
                        title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($department_firstname) . ' ' . htmlspecialchars($department_lastname) ?>
                </span>
            </a>

            <div class="dropdown-menu">
                <a class="dropdown-item mt-1 department" data-id="<?= $_SESSION['department_id'] ?>">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Profile Settings
                </a>
                <a class="dropdown-item mt-1 departmentChangePass" data-id="<?= $_SESSION['department_id'] ?>">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Password
                </a>
                <a class="dropdown-item mt-1 mb-1 logout">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>