<!-- Main sidebar container -->
<aside class="main-sidebar sidebar-dark-primary">
    <!-- Profile Sidebar -->
    <a href="home.php" class="brand-link">
    <img src="../assets/image/4.png" alt="Profile Customer" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?= $_SESSION['customer_name'] ?></span>
    </a>

    <!-- Sidebar menu links -->
    <div id="target" class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">Monitor</li>

                <li class="nav-item"><a href="../customer/home.php" class="nav-link"><i class="nav-icon bi bi-calendar-date-fill"></i><p class="ml-2">Calendar</p></a></li>

                <li class="nav-item"><a href="../customer/request.php" class="nav-link"><i class="nav-icon bi bi-clipboard-check-fill"></i><p class="ml-2">My Request</p></a></li>

                <li class="nav-item"><a href="../customer/booking.php" class="nav-link"><i class="nav-icon bi bi-book-fill"></i><p class="ml-2">My Bookings</p></a></li>

                <li class="nav-item"><a href="../customer/my-account.php" class="nav-link"><i class="nav-icon bi bi-person-fill"></i><p class="ml-2">Account Settings</p></a></li>
            </ul>
        </nav>
    </div>
</aside>
