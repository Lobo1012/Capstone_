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
                <li class="nav-header"><p class="h6">Monitor</p></li>
                <li class="nav-item"><a href="home.php" class="nav-link"><i class="nav-icon bi bi-tv-fill"></i><p class="ml-2 h6">Dashboard</p></a></li>
                <li class="nav-item"><a href="request.php" class="nav-link"><i class="nav-icon bi bi-clipboard-check-fill"></i><p class="ml-2 h6">Paid list</p></a></li>
                <li class="nav-item"><a href="booking.php" class="nav-link"><i class="nav-icon bi bi-book-fill"></i><p class="ml-2 h6">Unpaid list</p></a></li>
                <li class="nav-header"><p class="h6">Schedule</p></li>
                <li class="nav-item"><a href="home.php" class="nav-link"><i class="nav-icon bi bi-calendar-date-fill"></i><p class="ml-2 h6">Calendar</p></a></li>
            </ul>
        </nav>
    </div>
</aside>