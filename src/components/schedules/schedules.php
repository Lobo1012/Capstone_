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
            <div class="container">
                <?php foreach (fetchScheduleData($pdo) as $schedule): ?>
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
    <div class="col-md-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.376075915691!2d124.60095657065057!3d11.010384530886926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3307f131d2ab0ad5%3A0xc22c5f5d5de97bf1!2sEastern%20Visayas%20State%20University%20-%20Ormoc%20City%20Campus!5e0!3m2!1sen!2sph!4v1704689527442!5m2!1sen!2sph" class="rounded-lg shadow" width="400" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
