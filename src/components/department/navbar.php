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
                    <img src="../../src/uploads/department/<?= htmlspecialchars(strval($department_id)) . '/' . htmlspecialchars($department_photo) ?>" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($department_firstname) . ' ' . htmlspecialchars($department_lastname) ?>
                </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-light">
                    <?php if ($department_photo !== 'N/A'): ?>
                        <img src="../../src/uploads/department/<?= htmlspecialchars(strval($department_id)) . '/' . htmlspecialchars($department_photo) ?>" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                    <?php else: ?>
                        <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Department profile" title="Profile">
                    <?php endif; ?>

                    <p small="h6">
                        <?= htmlspecialchars($department_firstname) . ' ' . htmlspecialchars($department_lastname) ?>
                        <small>Member since <?= htmlspecialchars(date('F Y', strtotime($department_created))) ?></small>
                    </p>
                </li>

                <!-- Menu Footer-->
                <div class="modal-footer d-flex justify-content-center">
                    <div class="btn-group-vertical">
                        <button type="button" class="btn btn-default btn-sm my-1 department" data-id="<?= $_SESSION['department_id'] ?>">Update</button>
                        <a href=""><button type="button" class="btn btn-default btn-sm my-1">Change Password</button></a>
                        <button type="button" class="btn btn-danger btn-sm my-4 logout">Logout</button>
                    </div>
                </div>
            </ul>
        </li>
    </ul>
</nav>