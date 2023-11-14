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
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <?php if ($department_photo !== 'N/A'): ?>
                    <img src="../../src/uploads/department/<?= htmlspecialchars(strval($department_id)) . '/' . htmlspecialchars($department_photo) ?>"
                        class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/4.png" class="user-image rounded-circle shadow" alt="Department profile"
                        title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($department_firstname) . ' ' . htmlspecialchars($department_lastname) ?>
                </span>
            </a>

            <div class="dropdown-menu">
                <a class="dropdown-item mt-1 department" data-id="<?= $_SESSION['department_id'] ?>" style="cursor:pointer;">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Profile Settings
                </a>
                <a class="dropdown-item mt-1 departmentChangePass" data-id="<?= $_SESSION['department_id'] ?>" style="cursor:pointer;">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Password
                </a>
                <a class="dropdown-item mt-1 mb-1 logout" style="cursor:pointer;">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>