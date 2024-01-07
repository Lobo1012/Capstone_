<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Upcoming Schedules</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Upcoming Schedules</p></li>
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
                <h6 class="text-muted text-center">No upcoming schedules at the moment. Book your event now!</h6>
            </div>
        <?php else: ?>
            <div class="container mt-4">
                <?php foreach (fetchScheduleData($pdo) as $schedule): ?>
                    <div class="row mb-4">
                        <div class="col-lg-6">
                            <p class="text-lg font-weight-normal text-muted">
                                <?= htmlspecialchars(date('F j h:00 A', strtotime($schedule['event_started']))) . ' - ' . htmlspecialchars(date('F j h:00 A', strtotime($schedule['event_ended']))) ?>
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <h3 class="text-lg font-weight-bold">
                                <p class="font-weight-medium text-secondary"><?= htmlspecialchars($schedule['event_name']) ?>, <?= htmlspecialchars($schedule['venue_name']) ?></p>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
