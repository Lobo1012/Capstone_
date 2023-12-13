<!-- Change the Value in list area not a final -->
<section class="bg-white dark:bg-gray-900">
    <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl grid grid-cols-1 sm:grid-cols-2">
        <?php if (isset($_GET['venue_id'])) { ?>
            <?php if (isset($_GET['venue_id'])) { ?>
                <?php $venueId = $_GET['venue_id']; ?>
                <?php $venueDetails = getVenueDetails($pdo, $venueId); ?>
                <?php if ($venueDetails) { ?>
                    <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
                        <h3 class="details load-hidden mb-4 text-3xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="details"><?= htmlspecialchars($venueDetails['venue_name']) ?></h3>
                        <!-- List -->
                        <ul role="list" class="mb-8 space-y-4 text-left">
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 20">
                                    <path d="M8 0a7.992 7.992 0 0 0-6.583 12.535 1 1 0 0 0 .12.183l.12.146c.112.145.227.285.326.4l5.245 6.374a1 1 0 0 0 1.545-.003l5.092-6.205c.206-.222.4-.455.578-.7l.127-.155a.934.934 0 0 0 .122-.192A8.001 8.001 0 0 0 8 0Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/>
                                </svg>
                                <span class="font-medium text-gray-700 dark:text-gray-300">Location: <span class="font-normal text-gray-700 dark:text-gray-300"><?= htmlspecialchars($venueDetails['address']) ?></span></span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 19 18">
                                    <path d="M18 13.446a3.02 3.02 0 0 0-.946-1.985l-1.4-1.4a3.054 3.054 0 0 0-4.218 0l-.7.7a.983.983 0 0 1-1.39 0l-2.1-2.1a.983.983 0 0 1 0-1.389l.7-.7a2.98 2.98 0 0 0 0-4.217l-1.4-1.4a2.824 2.824 0 0 0-4.218 0c-3.619 3.619-3 8.229 1.752 12.979C6.785 16.639 9.45 18 11.912 18a7.175 7.175 0 0 0 5.139-2.325A2.9 2.9 0 0 0 18 13.446Z"/>
                                </svg>
                                <span class="font-medium text-gray-700 dark:text-gray-300">Contact No: <span class="font-normal text-gray-700 dark:text-gray-300"><?= htmlspecialchars($venueDetails['phone']) ?></span></span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
                                    <path d="M15.045.007 9.31 0a1.965 1.965 0 0 0-1.4.585L.58 7.979a2 2 0 0 0 0 2.805l6.573 6.631a1.956 1.956 0 0 0 1.4.585 1.965 1.965 0 0 0 1.4-.585l7.409-7.477A2 2 0 0 0 18 8.479v-5.5A2.972 2.972 0 0 0 15.045.007Zm-2.452 6.438a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                                </svg>
                                <span class="font-medium text-gray-700 dark:text-gray-300">Price: <span class="font-normal text-gray-700 dark:text-gray-300">₱<?= htmlspecialchars(number_format((float)$venueDetails['price'], 2, '.', ',')) ?> per hour</span></span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                                </svg>
                                <span class="font-medium text-gray-700 dark:text-gray-300">Description: <span class="font-normal text-gray-700 dark:text-gray-300"><?= htmlspecialchars($venueDetails['description']) ?></span></span>
                            </li>
                        </ul>
                    </div>
                </div> <!-- Closing div added here -->
        <?php }}} ?>
    </div>
</section>