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
    
    <!-- Sidebar menu links -->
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
                <li class="nav-item">
                    <a href="pending.php" class="nav-link">
                        <i class="nav-icon bi bi-hourglass-split"></i>
                        <p class="ml-2 h6">Pending Payments</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="gcash.php" class="nav-link">
                        <i class="nav-icon bi bi-credit-card-2-front-fill"></i>
                        <p class="ml-2 h6">GCash Payments</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="walk-in.php" class="nav-link">
                        <i class="nav-icon bi bi-person-walking"></i>
                        <p class="ml-2 h6">Walk-in Payments</p>
                    </a>
                </li>

                <!-- Schedule -->
                <li class="nav-header">
                    <p class="h6">Schedule</p>
                </li>
                <li class="nav-item">
                    <a href="calendar.php" class="nav-link">
                        <i class="nav-icon bi bi-calendar-date-fill"></i>
                        <p class="ml-2 h6">Calendar</p>
                    </a>
                </li>

                <!-- Settings -->
                <li class="nav-header">
                    <p class="h6">Settings</p>
                </li>
                <li class="nav-item">
                    <a type="button" class="nav-link paymentInfoCashierBtn">
                        <svg class="nav-icon" style="margin-right: 3.8px; margin-left: 0px;" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="none">
                            <path stroke="#C2C7D0" stroke-linecap="round" stroke-linejoin="round" stroke-width="12" d="M84 96h36c0 19.882-16.118 36-36 36s-36-16.118-36-36 16.118-36 36-36c9.941 0 18.941 4.03 25.456 10.544"/>
                            <path fill="#C2C7D0" d="M145.315 66.564a6 6 0 0 0-10.815 5.2l10.815-5.2ZM134.5 120.235a6 6 0 0 0 10.815 5.201l-10.815-5.201Zm-16.26-68.552a6 6 0 1 0 7.344-9.49l-7.344 9.49Zm7.344 98.124a6 6 0 0 0-7.344-9.49l7.344 9.49ZM84 152c-30.928 0-56-25.072-56-56H16c0 37.555 30.445 68 68 68v-12ZM28 96c0-30.928 25.072-56 56-56V28c-37.555 0-68 30.445-68 68h12Zm106.5-24.235C138.023 79.09 140 87.306 140 96h12c0-10.532-2.399-20.522-6.685-29.436l-10.815 5.2ZM140 96c0 8.694-1.977 16.909-5.5 24.235l10.815 5.201C149.601 116.522 152 106.532 152 96h-12ZM84 40c12.903 0 24.772 4.357 34.24 11.683l7.344-9.49A67.733 67.733 0 0 0 84 28v12Zm34.24 100.317C108.772 147.643 96.903 152 84 152v12a67.733 67.733 0 0 0 41.584-14.193l-7.344-9.49Z"/>
                            <path stroke="#C2C7D0" stroke-linecap="round" stroke-linejoin="round" stroke-width="12" d="M161.549 58.776C166.965 70.04 170 82.666 170 96c0 13.334-3.035 25.96-8.451 37.223"/>
                        </svg>
                        <p class="ml-2 h6">GCash Info</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>