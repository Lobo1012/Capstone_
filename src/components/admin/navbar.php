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
        <?php if ($admin_photo !== 'N/A'): ?>
          <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin_id)) . '/' . htmlspecialchars($admin_photo) ?>" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php else: ?>
          <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php endif; ?>

        <span class="d-none d-md-inline ml-1 h6">
          <?= htmlspecialchars($admin_username) ?>
        </span>
      </a>

      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <li class="user-header bg-light">
          <?php if ($admin_photo !== 'N/A'): ?>
            <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin_id)) . '/' . htmlspecialchars($admin_photo) ?>" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
          <?php else: ?>
            <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
          <?php endif; ?>
          
          <p class="h6">
            <?= htmlspecialchars($admin_username) ?>
            <small>Member since <?= htmlspecialchars(date('F Y', strtotime($admin_created))) ?></small>
          </p>
        </li>

        <!-- Menu Footer-->
        <div class="modal-footer d-flex justify-content-center">
          <div class="btn-group-vertical">
              <button type="button" class="btn btn-default btn-sm my-1 admin" data-id="<?= $_SESSION['admin_id'] ?>">Update</button>
              <a href=""><button type="button" class="btn btn-default btn-sm my-1">Change Password</button></a>
              <button type="button" class="btn btn-danger btn-sm my-4 logout">Logout</button>
          </div>
        </div>
      </ul>
    </li>
  </ul>
</nav>