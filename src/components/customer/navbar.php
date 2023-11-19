<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-0">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item" title="Menu">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <h5><i class="bi bi-list"></i></h5><a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        
        <li class="nav-item dropdown">
            <div class="nav-link" data-toggle="dropdown">
                <i class="bi bi-bell-fill"></i>
                <span id="notificationCount" class="badge badge-danger navbar-badge" ><?=$customer_notif_count?></span>
                </div>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notificationList">
                <?php if (empty($dept_notifications)): ?>
                    <div class="dropdown-item text-center">
                        <h3 class="dropdown-item-title">You currently have no notifications.</h3>
                    </div>
                <?php else: ?>
                <?php foreach ($customer_notifications as $notification): ?>
                    <div class="dropdown-item">
                        <h3 class="dropdown-item-title"><?= htmlspecialchars(ucfirst($notification['notification_type'])) ?></h3>
                        <p class="text-sm"><?= htmlspecialchars(ucfirst($notification['notification_message'])) ?></p>
                        <p class="text-sm text-muted">
                        <?php
                            // Set the timezone to Asia/Manila
                            date_default_timezone_set('Asia/Manila');

                            // Assuming $notification['created_at'] is in a valid datetime format
                            $notificationTime = new DateTime($notification['created_at']);
                            $currentTime = new DateTime();
                            $timeDiff = $currentTime->diff($notificationTime);

                            if ($timeDiff->y > 0 || $timeDiff->m > 0 || $timeDiff->d > 0) {
                                // Display the full date and year if the notification is more than a day old
                                echo $notificationTime->format('F j, Y');
                            } elseif ($timeDiff->h > 0) {
                                // Display hours ago if it's within the same day
                                echo $timeDiff->h . ' hour/s ago';
                            } elseif ($timeDiff->i > 0) {
                                // Display minutes ago if it's within the same hour
                                echo $timeDiff->i . ' min/s ago';
                            } else {
                                // Display just now if it's within the same minute
                                echo 'Just now';
                            }
                        ?>
                        </p>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
                <div class="dropdown-divider"></div>
            </div>
        </li>
    

        <!-- Profile Dropdown Menu -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <?php if ($customer_photo !== 'N/A'): ?>
                    <img src="../../src/uploads/customer/<?= htmlspecialchars(strval($customer_id)) . '/' . htmlspecialchars($customer_photo) ?>"
                        class="user-image rounded-circle shadow" alt="Customer profile" title="Profile">
                <?php else: ?>
                    <img src="../assets/image/profile.jpg" class="user-image rounded-circle shadow" alt="Customer profile"
                        title="Profile">
                <?php endif; ?>

                <span class="d-none d-md-inline ml-1 h6">
                    <?= htmlspecialchars($customer_firstname) . ' ' . htmlspecialchars($customer_lastname) ?>
                </span>
            </a>

            <div class="dropdown-menu">
                <a class="dropdown-item mt-1 customer" data-id="<?= $_SESSION['customer_id'] ?>">
                    <i class="drop-icon bi bi-person-fill mr-2"></i>Profile Settings
                </a>
                <a class="dropdown-item mt-1 customerChangePass" data-id="<?= $_SESSION['customer_id'] ?>">
                    <i class="drop-icon bi bi-key-fill mr-2"></i>Password
                </a>
                <a class="dropdown-item mt-1 mb-1 logout">
                    <i class="drop-icon bi bi-power mr-2"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>