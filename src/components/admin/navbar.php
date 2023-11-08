<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item" title="Menu">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <h5><i class="bi bi-list"></i></h5><a>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Profile Dropdown Menu -->
    <li class="nav-item dropdown user-menu">
      <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <?php if ($_SESSION['admin_photo'] !== 'N/A'): ?>
          <!-- Uploaded profile photo -->
          <img src="../../src/uploads/admin/<?= htmlspecialchars($_SESSION['admin_id']) . '/' . htmlspecialchars($_SESSION['admin_photo']) ?>" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php else: ?>
          <!-- Default profile photo -->
          <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php endif; ?>

        <span class="d-none d-md-inline ml-1 h6">
          <b><?= htmlspecialchars($_SESSION['admin_username']) ?></b>
        </span>
      </a>

      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <!-- User image -->
        <li class="user-header bg-light">
          <?php if ($_SESSION['admin_photo'] !== 'N/A'): ?>
            <!-- Uploaded profile photo -->
            <img src="../../src/uploads/admin/<?= htmlspecialchars($_SESSION['admin_id']) . '/' . htmlspecialchars($_SESSION['admin_photo']) ?>" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
          <?php else: ?>
            <!-- Default profile photo -->
            <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
          <?php endif; ?>
          
          <p class="h6">
            <?= htmlspecialchars($_SESSION['admin_username']) ?>
            <small>Member since Nov. 2023</small>
          </p>
        </li>
        <!-- Menu Footer-->
        <div class="modal-footer d-flex justify-content-center">
          <div class="btn-group-vertical">
              <!-- Update button -->
              <button type="button" class="btn btn-default btn-sm my-1 admin" data-id="<?= $_SESSION['admin_id'] ?>">Update</button>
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