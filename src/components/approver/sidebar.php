<!-- Main sidebar container -->
<aside class="main-sidebar sidebar-dark-primary">
    <a href="home.php" class="brand-link">
        <?php if ($page_photo !== 'N/A'): ?>
            <img src="../../src/uploads/page/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
        <?php else: ?>
            <img src="../assets/image/4.png" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
        <?php endif; ?>

        <span class="brand-text"><?= htmlspecialchars($page_brand) ?></span>
    </a>

    <!-- Sidebar menu links -->
    <div id="target" class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header"><p class="h6">Monitor</p></li>

                <!-- Home Link -->
                <li class="nav-item">
                    <a href="home.php" class="nav-link">
                        <i class="nav-icon bi bi-calendar-date-fill"></i><p class="ml-2 h6">Calendar</p>
                    </a>
                </li>

                <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-hourglass-split"></i><p class="ml-2 h6">Pending Requests<i class="bi bi-chevron-left right"></i></p></a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="customer_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Customers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="department_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Department</p>
                        </a>
                    </li>
                </ul>

                <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-check-square-fill"></i><p class="ml-2 h6">Approved Requests<i class="bi bi-chevron-left right"></i></p></a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="customer_approved_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Customers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="department_approved_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Department</p>
                        </a>
                    </li>
                </ul>

                <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-x-square-fill"></i><p class="ml-2 h6">Rejected Requests<i class="bi bi-chevron-left right"></i></p></a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="customer_rejected_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Customers</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="department_rejected_requests.php" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p class="ml-2 h6">Department</p>
                        </a>
                    </li>
                </ul>
            </ul>
        </nav>
    </div>
</aside>
