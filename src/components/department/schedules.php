<!-- Upcoming Events Header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Upcoming Events</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../department/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Upcoming Events</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Content -->
<?php if (isScheduleEmpty($pdo) === true): ?>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 50vh;">
        <h4 class="text-muted text-center">No upcoming schedules at the moment. <a href="./venues.php">Book your event now</a>!</h4>
    </div>
<?php else: ?>
    <section class="bg-white text-dark" id="schedule">
        <div class="container d-flex align-items-center justify-content-center">
            <div class="col-lg-6 col-xl-8">
                <?php foreach (fetchScheduleData($pdo) as $schedule): ?>
                    <ul class="list-unstyled mb-0">
                        <li class="row d-flex flex-md-row py-4" style="display:flex;align-items:center">
                            <span class="flex-shrink-0 d-block mb-3 text-secondary col-md-6">
                                <?php
                                    $start_date = strtotime($schedule['start_date']);
                                    $end_date = strtotime($schedule['end_date']);

                                    echo date('M d', $start_date);

                                    if ($start_date === $end_date) {
                                        // If start date and end date are the same
                                        echo ', ' . date('Y', $start_date);
                                    } elseif (date('M Y', $start_date) === date('M Y', $end_date)) {
                                        // If start date and end date are in the same month
                                        echo ' - ' . date('d, Y', $end_date);
                                    } else {
                                        // If start date and end date are in different months
                                        echo ' - ' . date('M d, Y', $end_date);
                                    }
                                ?> 
                                (<?= date('g:i A', strtotime($schedule['start_time'])) . ' - ' . date('g:i A', strtotime($schedule['end_time'])) ?>)
                            </span>

                            <div class="col-md-6 border-left">
                                <h4 class="ml-4">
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
        </div>
    </section>
<?php endif; ?>