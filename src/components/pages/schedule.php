<section class="bg-white dark:bg-gray-900 antialiased" id="schedule">
    <div class="max-w-screen-xl px-4 py-8 mx-auto lg:px-6 sm:py-16 lg:py-24">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="headline load-hidden text-4xl font-extrabold leading-tight tracking-tight text-gray-900 dark:text-white" id="headline">Upcoming Schedules</h2>
            <div class="mt-4"></div>
        </div>
        <!-- Display Schedules -->
        <?php if (isScheduleEmpty($pdo) === true): ?>
            <p class="paragraph load-hidden mb-10 text-lg font-normal text-gray-500 dark:text-gray-400 lg:text-center md:text-center sm:text-center lg:text-xl xl:px-60" id="paragraph">No upcoming schedules at the moment. Book your event now!</p>
        <?php else: ?>
            <div class="flow-root max-w-3xl mx-auto mt-8 sm:mt-12 lg:mt-16">
                <?php foreach (fetchScheduleData($pdo) as $schedule): ?>
                    <div class="-my-4 divide-y divide-gray-200 dark:divide-gray-700">
                        <div class="item flex flex-col mx-auto gap-2 py-4 sm:gap-6 sm:flex-row sm:items-center" id="item">
                            <p class="w-50 text-lg font-normal text-gray-500 sm:text-right dark:text-gray-400 shrink-0 lg:text-center md:text-center sm:text-center"><?= htmlspecialchars(date('F j h:00 A', strtotime($schedule['event_started']))) . ' - ' . htmlspecialchars(date('F j h:00 A', strtotime($schedule['event_ended']))) ?></p>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    <a href="./src/calendar/index.php" class="font-medium text-gray-600 dark:text-gray-400 dark:hover:text-white hover:underline"><?= htmlspecialchars($schedule['event_name']) ?>,<?= htmlspecialchars($schedule['venue_name']) ?></a>
                                </h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>