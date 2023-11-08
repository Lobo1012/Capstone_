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
                <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="User Image" title="Profile"/>
                <span class="d-none d-md-inline ml-1 h6">
                    <b?><?= htmlspecialchars($_SESSION['approver_name']) ?></b>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <!-- User image -->
                <li class="user-header bg-light">
                    <img src="../assets/image/2.jpg" class="rounded-circle" alt="User Image" />
                    <p class="h6">
                        <?= htmlspecialchars($_SESSION['approver_name']) ?>
                        <small>Member since Nov. 2023</small>
                    </p>
                </li>
                <!-- Menu Footer-->
                <div class="modal-footer d-flex justify-content-center">
                    <div class="btn-group-vertical">
                        <!-- Update button -->
                        <button type="button" class="btn btn-default btn-sm my-1 approver" data-id="<?= $_SESSION['approver_id'] ?>">Update</button>
                        <!-- Change password button -->
                        <a href="">
                            <button type="button" class="btn btn-default btn-sm my-1">Change Password</button>
                        </a>
                        <!-- Logout button -->
                        <button type="button" class="btn btn-danger btn-sm my-4 logout">Logout</button>
                    </div>
                </div>
            </ul>
        </li>
    </ul>
</nav>