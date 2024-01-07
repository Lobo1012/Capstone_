<section class="content-header">
    <div class="container">
        <div class="row mb-4">
            <div class="col-sm-6">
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
                                <?= htmlspecialchars(date('F j h:00 A', strtotime($schedule['start_date'] . ' ' . $schedule['start_time']))) . ' - ' . htmlspecialchars(date('F j h:00 A', strtotime($schedule['end_date'] . ' ' . $schedule['end_time']))) ?>
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <h3 class="text-lg font-weight-bold">
                                <a href="./src/calendar/index.php" class="font-weight-medium text-secondary"><?= htmlspecialchars($schedule['event_name']) ?>, <?= htmlspecialchars($schedule['venue_name']) ?></a>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
