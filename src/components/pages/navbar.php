<!-- Navbar -->
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">
        <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>
        <a href="index.php" class="navbar-brand">
            <?php if ($page_photo !== 'N/A'): ?>
                <img src="./src/uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
            <?php else: ?>
                <img src="./src/assets/image/profile.jpg" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand">
            <?php endif; ?>
            <span class="brand-text font-weight-light"><?= htmlspecialchars($page_brand) ?></span>
        </a>

        <div class="collapse navbar-collapse order-3 justify-content-md-center" id="navbarCollapse">
            <!-- Left navbar links -->
                <ul class="navbar-nav ml-2">
                    <li class="nav-item active">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="./src/schedules/index.php" class="nav-link">Schedules</a>
                    </li>
                    <li class="nav-item">
                        <a href="./src/venue/index.php" class="nav-link">Venues</a>
                    </li>
                    <li class="nav-item">
                        <a href="./src/calendar/index.php" class="nav-link">Calendar</a>
                    </li>
                    <li class="nav-item">
                        <a href="./src/verify/index.php" class="nav-link">Verify</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Right navbar links -->
    <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <a href="./src/customer/index.php" type="button" class="btn btn-default mr-2" target="_blank">Login</a>
        <a href="./src/customer/register.php" type="button" class="btn btn-primary" target="_blank">Sign Up</a>
    </ul>
    </div>
</nav>