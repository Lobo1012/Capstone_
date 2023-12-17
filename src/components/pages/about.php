<section class="bg-white dark:bg-gray-900" id="aboutSection">
    <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
        <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
            <h2 class="headline load-hidden mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white" id="headline">About Us</h2>
            <p class="paragraph load-hidden mb-4" id="paragraph">
                <!-- About display -->
                <?= htmlspecialchars($page_about) ?>
            </p>
        </div>
        <div class="grid grid-cols-2 gap-4 mt-8">
            <!-- About photo A display -->
            <?php if ($about_photo_a !== 'N/A'): ?>
                <img src="./src/uploads/about_a/<?= 1 . '/' . htmlspecialchars($about_photo_a) ?>" class="image load-hidden w-full rounded-lg shadow-xl dark:shadow-gray-800" alt="about" id="image"/>
            <?php else: ?>
                <img src="./src/assets/image/image-1.jpg" class="image load-hidden w-full rounded-lg shadow-xl dark:shadow-gray-800" alt="about-a" id="image"/>
            <?php endif; ?>
            <!-- About photo A display -->
            <?php if ($about_photo_b !== 'N/A'): ?>
                <img src="./src/uploads/about_b/<?= 1 . '/' . htmlspecialchars($about_photo_b) ?>" class="image2 load-hidden mt-4 w-full lg:mt-10 rounded-lg shadow-xl dark:shadow-gray-800" alt="about" id="image2"/>
            <?php else: ?>
                <img src="./src/assets/image/image-2.jpg" class="image2 load-hidden mt-4 w-full lg:mt-10 rounded-lg shadow-xl dark:shadow-gray-800" alt="about" id="image2"/>
            <?php endif; ?>
        </div>
    </div>
</section>