<!-- Admin sidebar -->
<aside class="main-sidebar sidebar-dark-primary">
  <!-- Head sidebar -->
  <a href="../admin/home.php" class="brand-link">
    <!-- Brand logo -->
    <?php if ($page_photo !== 'N/A'): ?>
      <img src="../../src/uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
    <?php else: ?>
      <img src="../assets/image/profile.jpg" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
    <?php endif; ?>
    <!-- Brand name -->
    <span class="brand-text"><?= htmlspecialchars($page_brand) ?></span>
  </a>

  <!-- Content sidebar -->
  <div id="target" class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Monitor -->
        <li class="nav-header">
          <p class="h6">Monitor</p>
        </li>
        <li class="nav-item">
          <a href="../admin/home.php" class="nav-link">
            <i class="nav-icon bi bi-tv-fill"></i>
            <p class="ml-2 h6">Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-clipboard2-check-fill"></i>
            <p class="ml-2 h6">Approval List<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/customer-approval.php" class="nav-link">
                <i class="nav-icon bi bi-people-fill"></i>
                <p class="ml-2 h6">Customer</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/department-approval.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill"></i>
                <p class="ml-2 h6">Department</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Manage Accounts -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-person-fill-gear"></i>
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
                <p class="ml-2 h6">Approver</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/cashier-account.php" class="nav-link">
                <i class="nav-icon bi bi-cash-coin"></i>
                <p class="ml-2 h6">Cashier</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/department-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill"></i>
                <p class="ml-2 h6">Departments</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-account.php" class="nav-link">
                <i class="nav-icon bi bi-people-fill"></i>
                <p class="ml-2 h6">Customers</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Bookings -->
        <li class="nav-header">
          <p class="h6">Bookings</p>
        </li>
        <li class="nav-item">
          <a href="../admin/department_book.php" class="nav-link">
            <i class="nav-icon bi bi-person-fill"></i>
            <p class="ml-2 h6">Department Heads</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="../admin/customer_book.php" class="nav-link">
            <i class="nav-icon bi bi-people-fill"></i>
            <p class="ml-2 h6">Customers</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-wallet-fill"></i>
            <p class="ml-2 h6">Customer Payments<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
                <li class="nav-item"><a href="customer_payments.php" class="nav-link"><i class="nav-icon bi bi-hourglass-split"></i><p class="ml-2 h6">Pending Payments</p></a></li>
                <li class="nav-item"><a href="gcash.php" class="nav-link"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><p class="ml-2 h6">GCash Payments</p></a></li>
                <li class="nav-item"><a href="walk-in.php" class="nav-link"><i class="nav-icon bi bi-person-walking"></i><p class="ml-2 h6">Walk-in Payments</p></a></li>
          </ul>
        </li>
        <li class="nav-header">
          <p class="h6">Schedules</p>
        </li>
        <li class="nav-item">
          <a href="../admin/calendar.php" class="nav-link">
            <i class="nav-icon bi bi-calendar-date-fill"></i>
            <p class="ml-2 h6">Calendar</p>
          </a>
        </li>

        <!-- Manage -->
        <li class="nav-header">
          <p class="h6">Manage</p>
        </li>
        <li class="nav-item">
          <a href="../admin/eventTypes.php" class="nav-link">
            <i class="nav-icon bi bi-collection-fill"></i>
            <p class="ml-2 h6">Event Types</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="../admin/department.php" class="nav-link">
            <i class="nav-icon bi bi-diagram-3-fill"></i>
            <p class="ml-2 h6">Departments</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-building-fill"></i>
            <p class="ml-2 h6">Venue Settings<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/manage_venue.php" class="nav-link">
                <i class="nav-icon bi bi-map-fill"></i>
                <p class="ml-2 h6">Manage Venues</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/equipments.php" class="nav-link">
                <i class="nav-icon bi bi-lightbulb-fill"></i>
                <p class="ml-2 h6">Manage Equipments</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Manage -->
        <li class="nav-header">
          <p class="h6">Activity Logs</p>
        </li>
        <li class="nav-item">
          <a href="../admin/history.php" class="nav-link">
            <i class="nav-icon bi bi-clock-history"></i>
            <p class="ml-2 h6">History</p>
          </a>
        </li>

        <!-- Settings -->
        <li class="nav-header">
          <p class="h6">Settings</p>
        </li>
          <li class="nav-item">
            <a href="../admin/pages.php" class="nav-link">
              <i class="nav-icon bi bi-stack"></i>
              <p class="ml-2 h6">Customize Pages</p>
            </a>
          </li>
          <li class="nav-item">
            <a type="button" class="nav-link paymentInfoBtn">
              <i class="nav-icon bi bi-credit-card-2-front-fill"></i>
              <p class="ml-2 h6">Update GCash</p>
            </a>
          </li>
          <li class="nav-item">
            <a type="button" class="nav-link officialsBtn">
            <i class="nav-icon bi bi-person-bounding-box"></i>
              <p class="ml-2 h6">Update Officials</p>
            </a>
          </li>
          <li class="nav-item">
            <a type="button" class="nav-link backupBtn">
              <i class="nav-icon bi bi-arrow-repeat"></i>
              <p class="ml-2 h6">Backup</p>
            </a>
          </li>
        </li>
      </ul>
    </nav>
  </div>
</aside>