<footer class="p-4 bg-white md:p-8 lg:p-10 dark:bg-gray-900" id="footer">
    <div class="nav mx-auto max-w-screen-xl text-center" id="nav">
        <a href="javascript:void(0);" id="footerLogoLink" class="flex justify-center items-center text-2xl font-semibold text-gray-900 dark:text-white">
            <!-- Logo display -->
            <?php if ($page_photo !== 'N/A'): ?>
                <img src="./src/uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="mr-3 h-9 sm:h-9 rounded-full" alt="logo" />
            <?php else: ?>
                <img src="./src/assets/image/profile.jpg" class="mr-3 h-9 sm:h-9 rounded-full" alt="logo" />
            <?php endif; ?>
        </a>
        <p class="my-6 text-gray-500 dark:text-gray-400">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        <ul class="flex flex-wrap justify-center items-center mb-6 text-gray-900 dark:text-white">
            <li><a href="javascript:void(0);" id="footerHomeLink" class="mr-4 hover:underline md:mr-6 ">Home</a></li>
            <li><a href="javascript:void(0);" id="footerAboutLink" class="mr-4 hover:underline md:mr-6 ">About</a></li>
            <li><a href="javascript:void(0);" id="footerPricingLink" class="mr-4 hover:underline md:mr-6 ">Pricing</a></li>
            <li><a href="javascript:void(0);" id="footerScheduleLink" class="mr-4 hover:underline md:mr-6">Schedule</a></li>
            <!-- <li><a href="#" class="mr-4 hover:underline md:mr-6">FAQs</a></li>
            <li><a href="#" class="mr-4 hover:underline md:mr-6">Contact</a></li> -->
        </ul>
        <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">Copyright <?= date('Y') ?> <a href="javascript:void(0);" id="footerBrandLink" class="hover:underline">EVSU Venue Reservation</a>. All rights reserved.</span>
    </div>
</footer>