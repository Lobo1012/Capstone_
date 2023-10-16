<!-- Main sidebar container -->
<aside data-overlayscrollbars-initialize class="main-sidebar sidebar-dark-primary">
    <!-- Profile Sidebar -->
    <a href="home.php" class="brand-link">
    <img src="../assets/image/4.png" alt="Profile Admin" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?= $_SESSION['admin_username'] ?></span>
    </a>
    <div id="target" class="sidebar overlayscrollbars" data-overlayscrollbars-initialize>
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-header">Monitor</li>
            <li class="nav-item"><a href="../admin/home.php" class="nav-link"><i class="nav-icon bi bi-tv-fill"></i><p class="ml-2">Dashboard</p></a></li>
            <li class="nav-item"><a href="../admin/approvals.php" class="nav-link"><i class="nav-icon bi bi-clipboard2-check-fill"></i><p class="ml-2">Approved-List</p></a></li>
            <li class="nav-item"><a href="../admin/bookings.php" class="nav-link"><i class="nav-icon bi bi-book-fill"></i><p class="ml-2">Book-List</p></a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-people-fill"></i><p class="ml-2">Manage Accounts<i class="bi bi-chevron-left right"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../admin/admin-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-fill-lock"></i>
                  <p class="ml-2">Admin</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/customer-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-lines-fill"></i>
                  <p class="ml-2">Customers</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/department-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-lines-fill"></i>
                  <p class="ml-2">Department</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/approver-account.php" class="nav-link">
                <i class="nav-icon bi bi-person-check-fill"></i>
                  <p class="ml-2">Approvers</p>
                </a>
              </li>
            </ul>

            <!--Approavl List-->
            <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-clipboard2-check-fill"></i><p class="ml-2">Approval List<i class="bi bi-chevron-left right"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../admin/admin-account.php" class="nav-link">
                <i class="nav-icon bi bi-hourglass-split"></i>
                  <p class="ml-2">Pending</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/customer-account.php" class="nav-link">
                <i class="nav-icon bi bi-check2-square"></i>
                  <p class="ml-2">Approved</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/department-account.php" class="nav-link">
                <i class="nav-icon bi bi-clipboard2-x-fill"></i>
                  <p class="ml-2">Disapproved</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../admin/approver-account.php" class="nav-link">
                <i class="nav-icon bi bi-x-circle-fill"></i>
                  <p class="ml-2">Cancelled</p>
                </a>
              </li>
            </ul>


            <li class="nav-header">Schedule</li>
            <li class="nav-item"><a href="../admin/calendar.php" class="nav-link"><i class="nav-icon bi bi-calendar-date-fill"></i><p class="ml-2">Calendar</p></a></li>


            <li class="nav-header">Customize</li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-building-fill"></i><p class="ml-2">Venue Settings<i class="bi bi-chevron-left right"></i></p></a>
            <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="../admin/manage_venue.php" class="nav-link">
                <i class="nav-icon bi bi-map-fill"></i>
                  <p class="ml-2">Manage Venue</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/general.html" class="nav-link">
                <i class="nav-icon bi bi-lightbulb-fill"></i>
                  <p class="ml-2">Equipments</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/icons.html" class="nav-link">
                <i class="nav-icon bi bi-tags-fill"></i>
                  <p class="ml-2">Pricings</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/buttons.html" class="nav-link">
                <i class="nav-icon bi bi-image-fill"></i>
                  <p class="ml-2">Gallery</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/sliders.html" class="nav-link">
                <i class="nav-icon bi bi-info-circle-fill"></i>
                  <p class="ml-2">Info</p>
                </a>
              </li>
            </ul>
            </li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-gear-fill"></i><p class="ml-2">Settings<i class="bi bi-chevron-left right"></i></p></a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="pages/UI/general.html" class="nav-link">
                <i class="nav-icon bi bi-person-fill"></i>
                  <p class="ml-2">Account Settings</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/UI/icons.html" class="nav-link">
                <i class="nav-icon bi bi-arrow-repeat"></i>
                  <p class="ml-2">Backups</p>
                </a>
              </li>
            </ul>
          </li>
        </nav>
    </div>
</aside>
