<section class="bg-white dark:bg-gray-900" id="pricing">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
            <h2 class="headline load-hidden mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="headline">Venue Pricing</h2>
        </div>
        <!-- Display Venues -->
        <?php if (isVenueEmpty($pdo) === true): ?>
            <p class="paragraph load-hidden mb-10 text-lg font-normal text-gray-500 dark:text-gray-400 lg:text-center md:text-center sm:text-center lg:text-xl xl:px-60" id="paragraph">There are no venues available at this time. Please check back later for updates.</p>
        </div>
    <?php else: ?>
        <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
            <?php foreach (displayVenueNames($pdo) as $venue): ?>
                <div class="item container mx-auto flex flex-col max-w-lg bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700" id="item">
                    <a href="#"><img src="./src/uploads/venue/<?= htmlspecialchars($venue['venue_id']) . '/' . htmlspecialchars($venue['photo']) ?>" class="rounded-t-lg max-w-xl" style="width: 100%; height: 240px" alt="Venue"></a>
                        <div class="p-5">
                            <a href="#"><h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= htmlspecialchars($venue['venue_name']) ?></h5></a>
                            <p class="mb-3 font-normal text-gray-700 dark:text-gray-300">₱<?= htmlspecialchars($venue['price']) ?> per Hour</p>
                            <p class="mb-3 font-normal text-gray-700 dark:text-gray-400"><?= htmlspecialchars($venue['description']) ?></p>
                            <a href="./src/gallery/index.php?venue_id= <?= htmlspecialchars($venue['venue_id']) ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"> More details
                                <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>