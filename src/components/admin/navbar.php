<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item" title="Menu">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
      <h5><i class="bi bi-list"></i></h5><a>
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
        <?php if ($admin_photo !== 'N/A'): ?>
          <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin_id)) . '/' . htmlspecialchars($admin_photo) ?>" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php else: ?>
          <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Admin profile" title="Profile">
        <?php endif; ?>

        <span class="d-none d-md-inline ml-1 h6">
          <?= htmlspecialchars($admin_username) ?>
        </span>
      </a>
      <div class="dropdown-menu" id="profile-btns">
        <a class="dropdown-item mt-1 admin" data-id="<?= $_SESSION['admin_id'] ?>">
          <i class="drop-icon bi bi-person-fill mr-2"></i>Profile Settings
        </a>
        <a class="dropdown-item mt-1 adminChangePass" data-id="<?= $_SESSION['admin_id'] ?>">
          <i class="drop-icon bi bi-key-fill mr-2"></i>Password
        </a>
        <button class="dropdown-item mt-1 mb-1 logout">
          <i class="drop-icon bi bi-power mr-2"></i>Logout
        </button>
      </div>
    </li>
  </ul>
</nav>