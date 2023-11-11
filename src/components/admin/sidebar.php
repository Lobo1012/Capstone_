<!-- Main sidebar container -->
<aside class="main-sidebar sidebar-dark-primary">
  <!-- Profile Sidebar -->
  <a href="../admin/home.php" class="brand-link">
    <?php if ($page_photo !== 'N/A'): ?>
      <img src="../../src/uploads/page/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
    <?php else: ?>
      <img src="../assets/image/4.png" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
    <?php endif; ?>

    <span class="brand-text"><?= htmlspecialchars($page_brand) ?></span>
  </a>
  <div id="target" class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu"
        data-accordion="false">
        <li class="nav-header">
          <p class="h6">Monitor</p>
        </li>
        <li class="nav-item"><a href="../admin/home.php" class="nav-link"><i class="nav-icon bi bi-tv-fill"></i>
            <p class="ml-2 h6">Dashboard</p>
          </a>
        </li>
        <!--Approval List-->
        <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-clipboard2-check-fill"></i>
            <p class="ml-2 h6">Approval List<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/customer-approval.php" class="nav-link">
                <i class="nav-icon bi bi-people-fill"></i>
                <p class="ml-2 h6">Customer </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/department-approval.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill"></i>
                <p class="ml-2 h6">Department </p>
              </a>
            </li>
          </ul>
          
          <!-- Manage Accounts -->
        <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-person-fill-gear"></i>
            <p class="ml-2 h6">Manage Accounts<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/admin-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill-lock"></i>
                <p class="ml-2 h6">Admin</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/account-requests.php" class="nav-link">
                <i class="nav-icon bi bi-person-exclamation"></i>
                <p class="ml-2 h6">Account Requests</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/approver-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-check-fill"></i>
                <p class="ml-2 h6">Approvers</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/department-account.php" class="nav-link">
              <i class="nav-icon bi bi-person-fill"></i>
                <p class="ml-2 h6">Department</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-account.php" class="nav-link">
                <i class="nav-icon bi bi-people-fill"></i>
                <p class="ml-2 h6">Customers</p>
              </a>
            </li>
          </ul>

        <!-- Bookings -->
        <li class="nav-header">
          <p class="h6">Bookings</p>
        </li>  
        <li class="nav-item"><a href="../admin/department_book.php" class="nav-link">
          <i class="nav-icon bi bi-person-fill"></i>
            <p class="ml-2 h6">Department Head</p>
          </a></li>
        <!--Customer List-->
        <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-people-fill"></i>
            <p class="ml-2 h6">Customers<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/customer_paid.php" class="nav-link">
                <i class="nav-icon bi bi-patch-check-fill"></i>
                <p class="ml-2 h6">Paid </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer_unpaid.php" class="nav-link">
              <i class="nav-icon bi bi-patch-exclamation-fill"></i>
                <p class="ml-2 h6">Unpaid </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer_pending.php" class="nav-link">
              <i class="nav-icon bi bi-hourglass-split"></i>
                <p class="ml-2 h6">Pending</p>
              </a>
            </li>
          </ul>
        <li class="nav-header">
          <p class="h6">Schedule</p>
        </li>
        <li class="nav-item"><a href="../admin/calendar.php" class="nav-link"><i
              class="nav-icon bi bi-calendar-date-fill"></i>
            <p class="ml-2 h6">Calendar</p>
          </a></li>

        <li class="nav-header">
          <p class="h6">Customize</p>
        </li>
        <li class="nav-item"><a href="../admin/eventTypes.php" class="nav-link"><i
              class="nav-icon bi bi-collection-fill"></i>
            <p class="ml-2 h6">Event Types</p>
          </a>
        </li>
        <li class="nav-item"><a href="../admin/department.php" class="nav-link">
          <i class="nav-icon bi bi-diagram-3-fill"></i>
            <p class="ml-2 h6">Department</p>
          </a>
        </li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-building-fill"></i>
            <p class="ml-2 h6">Venue Settings<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/manage_venue.php" class="nav-link">
                <i class="nav-icon bi bi-map-fill"></i>
                <p class="ml-2 h6">Manage Venue</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/equipments.php" class="nav-link">
                <i class="nav-icon bi bi-lightbulb-fill"></i>
                <p class="ml-2 h6">Equipments</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item"><a href="../admin/pages.php" class="nav-link">
        <i class="nav-icon bi bi-stack"></i>
            <p class="ml-2 h6">Pages</p>
          </a>
        </li>
        <li class="nav-item"><a href="../admin/pages.php" class="nav-link">
        <i class="nav-icon bi bi-file-earmark-text-fill"></i>
            <p class="ml-2 h6">Reports</p>
          </a>
        </li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-gear-fill"></i>
            <p class="ml-2 h6">Settings<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/UI/icons.html" class="nav-link">
                <i class="nav-icon bi bi-archive-fill"></i>
                <p class="ml-2 h6">Archives</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/backup.php" class="nav-link">
                <i class="nav-icon bi bi-arrow-repeat"></i>
                <p class="ml-2 h6">Backup</p>
              </a>
            </li>
          </ul>
        </li>
    </nav>
  </div>
</aside>