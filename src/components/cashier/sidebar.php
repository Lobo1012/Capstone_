<!-- Main sidebar container -->
<aside class="main-sidebar sidebar-dark-primary">
    <!-- Profile Sidebar -->
    <a href="home.php" class="brand-link">
        <?php if ($page_photo !== 'N/A'): ?>
            <img src="../../src/uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
        <?php else: ?>
            <img src="../assets/image/profile.jpg" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
        <?php endif; ?>

        <span class="brand-text"><?= htmlspecialchars($page_brand) ?></span>
    </a>
    
    <!-- Sidebar Links -->
    <div id="target" class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Monitor -->
                <li class="nav-header">
                    <p class="h6">Monitor</p>
                </li>

                <li class="nav-item">
                    <a href="home.php" class="nav-link">
                        <i class="nav-icon bi bi-tv-fill"></i>
                        <p class="ml-2 h6">Dashboard</p>
                    </a>
                </li>

                <!-- Customer Payments -->
                <li class="nav-header">
                    <p class="h6">Customer Payments</p>
                </li>
                
                <!-- PayPal -->
                <li class="nav-item">
                    <!-- PayPal Payments -->
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-paypal"></i>
                        <p class="ml-2 h6">Paypal Payments<i class="bi bi-chevron-left right"></i></p>
                    </a>

                    <!-- Pending -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="paypal.php" class="nav-link">
                                <i class="nav-icon bi bi-hourglass-split"></i>
                                <p class="ml-2 h6">Pending</p>
                            </a>
                        </li>

                        <!-- Paid -->
                        <li class="nav-item">
                            <a href="paid-paypal.php" class="nav-link">
                                <i class="nav-icon bi bi-cash-coin"></i>
                                <p class="ml-2 h6">Paid</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- maya -->
                <li class="nav-item">
                    <!-- maya Payments -->
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-wallet2"></i>
                        <p class="ml-2 h6">Maya Payments<i class="bi bi-chevron-left right"></i></p>
                    </a>

                    <!-- Pending -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="maya.php" class="nav-link">
                                <i class="nav-icon bi bi-hourglass-split"></i>
                                <p class="ml-2 h6">Pending</p>
                            </a>
                        </li>

                        <!-- Paid -->
                        <li class="nav-item">
                            <a href="paid-maya.php" class="nav-link">
                                <i class="nav-icon bi bi-cash-coin"></i>
                                <p class="ml-2 h6">Paid</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Walk-In -->
                <li class="nav-item">
                    <!-- Walk-In Payments -->
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-person-walking"></i>
                        <p class="ml-2 h6">Walk-In Payments<i class="bi bi-chevron-left right"></i></p>
                    </a>

                    <!-- Pending -->
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="walk-in.php" class="nav-link">
                                <i class="nav-icon bi bi-hourglass-split"></i>
                                <p class="ml-2 h6">Pending</p>
                            </a>
                        </li>

                        <!-- Paid -->
                        <li class="nav-item">
                            <a href="paid-walkin.php" class="nav-link">
                                <i class="nav-icon bi bi-cash-coin"></i>
                                <p class="ml-2 h6">Paid</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Failed Payments -->
                <li class="nav-item">
                    <a href="failed.php" class="nav-link">
                        <i class="nav-icon bi bi-person-exclamation"></i>
                        <p class="ml-2 h6">Failed Payments</p>
                    </a>
                </li>

                <!-- Schedule -->
                <li class="nav-header">
                    <p class="h6">Schedule</p>
                </li>

                <!-- Calendar -->
                <li class="nav-item">
                    <a href="calendar.php" class="nav-link">
                        <i class="nav-icon bi bi-calendar-date-fill"></i>
                        <p class="ml-2 h6">Calendar</p>
                    </a>
                </li>
                <!-- Reports -->
                <li class="nav-header">
                <p class="h6">Generate Reports</p>
                </li>
                <li class="nav-item">
                    <a href="payment_reports.php" class="nav-link">
                        <i class="nav-icon bi bi-graph-up-arrow"></i>
                        <p class="ml-2 h6">Payment Reports</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>