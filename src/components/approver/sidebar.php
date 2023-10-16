<!-- Main sidebar container -->
<aside data-overlayscrollbars-initialize class="main-sidebar sidebar-dark-primary">
    <!-- Profile Sidebar -->
    <a href="home.php" class="brand-link">
    <img src="../assets/image/4.png" alt="Profile approver" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?= $_SESSION['approver_name'] ?></span>
    </a>

    <!-- Sidebar menu links -->
    <div id="target" class="sidebar overlayscrollbars" data-overlayscrollbars-initialize>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">Monitor</li>

                <!-- Home Link -->
                <li class="nav-item">
                    <a href="home.php" class="nav-link">
                        <i class="nav-icon bi bi-tv-fill"></i><p class="ml-2">Calendar</p>
                    </a>
                </li>

                <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-book-fill"></i><p class="ml-2">Approval Requests<i class="bi bi-chevron-left right"></i></p></a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="customer_requests.php" class="nav-link">
                    <i class="nav-icon bi bi-person-lines-fill"></i>
                    <p class="ml-2">Customers</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="department_requests.php" class="nav-link">
                    <i class="nav-icon bi bi-person-lines-fill"></i>
                    <p class="ml-2">Department</p>
                    </a>
                </li>
                </ul>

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
