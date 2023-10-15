<!-- Main sidebar container -->
<aside data-overlayscrollbars-initialize class="main-sidebar sidebar-dark-primary sidebar-no-expand">
    <!-- Brand logo -->
    <a href="home.php" class="brand-link">
        <i class="fa-brands fa-react"></i>
        <span class="brand-text font-weight-light"><?= $_SESSION['approver_name'] ?></span>
    </a>

    <!-- Sidebar menu links -->
    <div id="target" class="sidebar overlayscrollbars" data-overlayscrollbars-initialize>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent nav-legacy" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">Monitor</li>

                <!-- Home Link -->
                <li class="nav-item">
                    <a href="home.php" class="nav-link">
                        <i class="nav-icon bi bi-tv-fill"></i><p class="ml-2">Calendar</p>
                    </a>
                </li>

                <!-- Bookings Link -->
                <li class="nav-item">
                    <a href="requests.php" class="nav-link">
                        <i class="nav-icon bi bi-book-fill"></i><p class="ml-2">Approval Requests</p>
                    </a>
                </li>

                <!-- Bookings Link -->
                <li class="nav-item">
                    <a href="approved.php" class="nav-link">
                        <i class="bi bi-hand-thumbs-up-fill"></i><p class="ml-2">Approved Requests</p>
                    </a>
                </li>

                 <!-- Bookings Link -->
                 <li class="nav-item">
                    <a href="disapproved.php" class="nav-link">
                        <i class="bi bi-hand-thumbs-down-fill"></i><p class="ml-2">Disapproved Requests</p>
                    </a>
                </li>

                <!-- Approver Account Link -->
                <li class="nav-item">
                    <a href="my-account.php" class="nav-link">
                        <i class="nav-icon bi bi-person-fill"></i><p class="ml-2">Account Settings</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>