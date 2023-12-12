<section class="bg-white dark:bg-gray-900">
    <div id="default-carousel" class="gallery load-hidden gap-16 items-center py-4 px-4 mx-auto max-w-screen-xl relative w-full" data-carousel="slide" id="gallery">
        <!-- Carousel wrapper -->
        <?php if (isset($_GET['venue_id'])): ?>
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                <?php $venueId = $_GET['venue_id'] ?>
                <?php $venueDetails = getVenueDetails($pdo, $venueId) ?>
                <?php if ($venueDetails): ?>
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <?php $photoPath1 = "../uploads/venue/{$venueId}/{$venueDetails['main_photo']}" ?>
                        <?php $photoPath2 = "../uploads/venue/{$venueId}/{$venueDetails['photo_1']}" ?>
                        <?php $photoPath3 = "../uploads/venue/{$venueId}/{$venueDetails['photo_2']}" ?>
                        <?php $photoPath4 = "../uploads/venue/{$venueId}/{$venueDetails['photo_3']}" ?>
                        <!-- Venue Photo 1 -->
                        <div class="hidden duration-700 ease-in-out" data-carousel-item<?= ($i === 1) ? '="active"' : '' ?>>
                            <img src="<?= htmlspecialchars($photoPath1) ?>" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Venue">
                        </div>
                        <!-- Venue Photo 2 -->
                        <div class="hidden duration-700 ease-in-out" data-carousel-item<?= ($i === 1) ? '="active"' : '' ?>>
                            <img src="<?= htmlspecialchars($photoPath2) ?>" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Venue">
                        </div>
                        <!-- Venue Photo 3 -->
                        <div class="hidden duration-700 ease-in-out" data-carousel-item<?= ($i === 1) ? '="active"' : '' ?>>
                            <img src="<?= htmlspecialchars($photoPath3) ?>" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Venue">
                        </div>
                        <!-- Venue Photo 4 -->
                        <div class="hidden duration-700 ease-in-out" data-carousel-item<?= ($i === 1) ? '="active"' : '' ?>>
                            <img src="<?= htmlspecialchars($photoPath4) ?>" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Venue">
                        </div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <!-- Slider controls -->
        <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
            <!-- Previous button content -->
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
            <!-- Next button content -->
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div>
</section>