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
