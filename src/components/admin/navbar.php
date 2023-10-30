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
        <img src="../assets/image/evsu-2.png" class="user-image rounded-circle shadow" alt="User Image" title="Profile"/>
        <span class="d-none d-md-inline ml-1 h6">
          <b?>
            <?= $_SESSION['admin_username'] ?></b>
        </span>
      </a>
      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <!-- User image -->
        <li class="user-header bg-light">
          <img src="../assets/image/2.jpg" class="rounded-circle" alt="User Image" />
          <p class="h6">
            <?= $_SESSION['admin_username'] ?>
            <small>Member since Nov. 2023</small>
          </p>
        </li>
        <!-- Menu Footer-->
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default btn-sm admin">Update</button>
          <button type="button" class="btn btn-danger btn-sm logout">Logout</button>
        </div>
      </ul>
    </li>
  </ul>
</nav>