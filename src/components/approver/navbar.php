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
        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <?php if ($approver_photo !== 'N/A'): ?>
                    <img src="../../src/uploads/approver/<?= htmlspecialchars(strval($approver_id)) . '/' . htmlspecialchars($approver_photo) ?>" class="user-image rounded-circle shadow" alt="Approver profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Approver profile" title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($approver_firstname) . ' ' . htmlspecialchars($approver_lastname) ?>
                </span>
            </a>
            
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-light">
                    <?php if ($approver_photo !== 'N/A'): ?>
                        <img src="../../src/uploads/approver/<?= htmlspecialchars(strval($approver_id)) . '/' . htmlspecialchars($approver_photo) ?>" class="user-image rounded-circle shadow" alt="Approver profile" title="Profile">
                    <?php else: ?>
                        <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Approver profile" title="Profile">
                    <?php endif; ?>

                    <p class="h6">
                        <?= htmlspecialchars($approver_firstname) . ' ' . htmlspecialchars($approver_lastname) ?>
                        <small>Member since <?= htmlspecialchars(date('F Y', strtotime($approver_created))) ?></small>
                    </p>
                </li>

                <!-- Menu Footer-->
                <div class="modal-footer d-flex justify-content-center">
                    <div class="btn-group-vertical">
                        <button type="button" class="btn btn-default btn-sm my-1 approver" data-id="<?= $_SESSION['approver_id'] ?>">Update</button>
                        <a href=""><button type="button" class="btn btn-default btn-sm my-1">Change Password</button></a>
                        <button type="button" class="btn btn-danger btn-sm my-4 logout">Logout</button>
                    </div>
                </div>
            </ul>
        </li>
    </ul>
</nav>