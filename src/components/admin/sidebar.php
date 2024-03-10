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
              <a href="../admin/office-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-check-fill"></i>
                <p class="ml-2 h6">Offices</p>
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
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-person-fill"></i>
            <p class="ml-2 h6">Departments<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/department_book.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-check-fill"></i>
                <p class="ml-2 h6">Scheduled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/dept-ongoing-events.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-minus-fill"></i>
                <p class="ml-2 h6">Ongoing</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/dept-cancelled-events.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-x-fill"></i>
                <p class="ml-2 h6">Cancelled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/dept-ended-events.php" class="nav-link">
                <i class="nav-icon bi bi-check-square-fill"></i>
                <p class="ml-2 h6">Ended</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
          <i class="nav-icon bi bi-person-check-fill"></i>
            <p class="ml-2 h6">Offices<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../admin/office_book.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-check-fill"></i>
                <p class="ml-2 h6">Scheduled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/office-ongoing-events.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-minus-fill"></i>
                <p class="ml-2 h6">Ongoing</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/office-cancelled-events.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-x-fill"></i>
                <p class="ml-2 h6">Cancelled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/office-ended-events.php" class="nav-link">
                <i class="nav-icon bi bi-check-square-fill"></i>
                <p class="ml-2 h6">Ended</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-people-fill"></i>
            <p class="ml-2 h6">Customers<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
          <li class="nav-item">
              <a href="../admin/customer-pending-bookings.php" class="nav-link">
                <i class="nav-icon bi bi-hourglass-split"></i>
                <p class="ml-2 h6">Pending</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-scheduled-bookings.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-check-fill"></i>
                <p class="ml-2 h6">Scheduled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-ongoing-bookings.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-minus-fill"></i>
                <p class="ml-2 h6">Ongoing</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-cancelled-bookings.php" class="nav-link">
                <i class="nav-icon bi bi-calendar-x-fill"></i>
                <p class="ml-2 h6">Cancelled</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/customer-ended-bookings.php" class="nav-link">
                <i class="nav-icon bi bi-check-square-fill"></i>
                <p class="ml-2 h6">Ended</p>
              </a>
            </li>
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
        <li class="nav-item">
          <a href="../admin/school_events.php" class="nav-link">
            <i class="nav-icon bi bi-calendar-event-fill"></i>
            <p class="ml-2 h6">School Events</p>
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
          <a href="../admin/office.php" class="nav-link">
            <i class="nav-icon bi bi-person-check-fill"></i>
            <p class="ml-2 h6">Offices</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="../admin/manage_venue.php" class="nav-link">
            <i class="nav-icon bi bi-building-fill"></i>
            <p class="ml-2 h6">Manage Venues</p>
          </a>
        </li>

        <!-- History -->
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
          <p class="h6">Generate Reports</p>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-graph-up-arrow"></i>
            <p class="ml-2 h6">Booking Reports<i class="bi bi-chevron-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            
            <li class="nav-item">
              <a href="../admin/department-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill"></i>
                <p class="ml-2 h6">Departments</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../admin/office-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-check-fill"></i>
                <p class="ml-2 h6">Offices</p>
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
        <!-- Settings -->
        <li class="nav-header">
          <p class="h6">Settings</p>
        </li>
          <li class="nav-item">
            <a href="../admin/pages.php" class="nav-link">
              <i class="nav-icon bi bi-stack"></i>
              <p class="ml-2 h6">Customize Page</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../admin/terms_and_conditions.php" class="nav-link">
              <i class="nav-icon  bi bi-file-earmark-check-fill"></i>
              <p class="ml-2 h6">Terms and Conditions</p>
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