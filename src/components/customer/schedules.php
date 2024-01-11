<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">My Upcoming Events</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Upcoming events</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="bg-white text-dark" id="schedule">
    <div class="container py-5">
        <!-- Display Schedules -->
        <?php if (isScheduleEmpty($pdo) === true): ?>
            <div class="container d-flex align-items-center justify-content-center" style="min-height: 50vh;"> 
                <h6 class="text-muted text-center">You have no upcoming schedules at the moment. Book your event now!</h6>
            </div>
        <?php else: ?>
            <div class="container">
                <?php foreach (fetchCustomerScheduleData($pdo) as $schedule): ?>
                    <div class="row text-center">
                        <div class="col-lg-6 mt-2">
                            <h5 class="text-dark">
                                <?= htmlspecialchars(date('F j h:00 A', strtotime($schedule['start_date'] . ' ' . $schedule['start_time']))) . ' - ' . htmlspecialchars(date('F j h:00 A', strtotime($schedule['end_date'] . ' ' . $schedule['end_time']))) ?>
                            </h5>
                        </div>
                        <div class="col-lg-6 mt-2">
                            <h5 class="font-weight-bold">
                                <p href="./src/calendar/index.php" class="font-weight-medium"><?= htmlspecialchars($schedule['event_name']) ?>, <?= htmlspecialchars($schedule['venue_name']) ?></p>
                            </h5>
                        </div>
                    </div>
                    <hr/>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>