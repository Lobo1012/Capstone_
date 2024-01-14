<section class="content-header">
    <div class="container">
        <div class="row mb-4">
            <div class="col-sm-6">
            </div>
        </div>
    </div>
</section>

<section class="bg-white text-dark" id="schedule">
    <div class="container d-flex align-items-center justify-content-center">
        <!-- Display Schedules -->
        <?php if (isScheduleEmpty($pdo) === true): ?>
            <div class="container d-flex align-items-center justify-content-center" style="min-height: 50vh; font-size: 2rem;">
                <h6 class="text-muted text-center" style="font-size: 1.8rem;">No upcoming schedules at the moment. Book your event now!</h6>
            </div>
        <?php else: ?>
            <div class="col-lg-6 col-xl-8">
                <?php foreach (fetchScheduleData($pdo) as $schedule): ?>
                    <ul class="list-unstyled mb-0">
                        <li class="row d-flex flex-md-row py-4" style="display:flex;align-items:center">
                            <span class="flex-shrink-0 d-block mb-3 text-secondary col-md-6">
                            <?= htmlspecialchars(date('F j - F j, h:i A', strtotime($schedule['start_date'] . ' ' . $schedule['start_time']))) . ' - ' . htmlspecialchars(date('h:i A', strtotime($schedule['end_date'] . ' ' . $schedule['end_time']))) ?>

                            </span>
                            <div class="col-md-6 border-left">
                                <h4 class="ml-4" href="./src/calendar/index.php">
                                    <?= htmlspecialchars($schedule['event_name']) ?>
                                </h4>
                                <p class="ml-4">
                                    <?= htmlspecialchars($schedule['venue_name']) ?>
                                </p>
                            </div>
                        </li>
                    </ul>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>