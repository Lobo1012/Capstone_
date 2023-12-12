<!-- Change the Value in list area not a final -->
<section class="bg-white dark:bg-gray-900">
    <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl grid grid-cols-1 sm:grid-cols-2">
        <?php if (isset($_GET['venue_id'])) { ?>
            <?php if (isset($_GET['venue_id'])) { ?>
                <?php $venueId = $_GET['venue_id']; ?>
                <?php $venueDetails = getVenueDetails($pdo, $venueId); ?>
                <?php if ($venueDetails) { ?>
                    <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
                        <h3 class="details load-hidden mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="details"><?= $venueDetails['venue_name'] ?></h3>
                        <!-- List -->
                        <ul role="list" class="mb-8 space-y-4 text-left">
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                                </svg>
                                <span>Range: <span class="font-semibold">6am-5pm</span></span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <!-- Icon -->
                                <svg class="w-[15px] h-[15px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
                                    <path d="M15.045.007 9.31 0a1.965 1.965 0 0 0-1.4.585L.58 7.979a2 2 0 0 0 0 2.805l6.573 6.631a1.956 1.956 0 0 0 1.4.585 1.965 1.965 0 0 0 1.4-.585l7.409-7.477A2 2 0 0 0 18 8.479v-5.5A2.972 2.972 0 0 0 15.045.007Zm-2.452 6.438a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                                </svg>
                                <span>Price: <span class="font-semibold">250 per hr</span></span>
                            </li>
                        </ul>
                    </div>
                </div> <!-- Closing div added here -->
                <div class="col-span-1">
                    <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
                        <h3 class="details load-hidden mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="details2">Description</h3>
                        <p class="mb-3 text-gray-500 dark:text-gray-400">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Reiciendis ex doloribus placeat libero excepturi ad quas delectus suscipit iure quasi</p>
                    </div>
                    <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
                        <h3 class="details load-hidden mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="details3">Test 2</h3>
                        <p class="mb-3 text-gray-500 dark:text-gray-400">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Reiciendis ex doloribus placeat libero excepturi ad quas delectus suscipit iure quasi</p>
                    </div>
                </div>
        <?php }}} ?>
    </div>
</section>