<section class="bg-white dark:bg-gray-900" id="about">
    <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
        <div class="font-normal text-gray-500 sm:text-lg dark:text-gray-400">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">About Us</h2>
            <p class="mb-4">
                <!-- About display -->
                <?= htmlspecialchars($page_about) ?>
            </p>
        </div>
        <div class="grid grid-cols-2 gap-4 mt-8">
            <!-- About photo A display -->
            <?php if ($about_photo_a !== 'N/A'): ?>
                <img src="./src/uploads/about_a/<?= 1 . '/' . htmlspecialchars($about_photo_a) ?>" class="w-full rounded-lg shadow-xl dark:shadow-gray-800" alt="about" />
            <?php else: ?>
                <img src="./src/assets/image/chae-1.jpg" class="w-full rounded-lg shadow-xl dark:shadow-gray-800" alt="about-a" />
            <?php endif; ?>
            <!-- About photo A display -->
            <?php if ($about_photo_b !== 'N/A'): ?>
                <img src="./src/uploads/about_b/<?= 1 . '/' . htmlspecialchars($about_photo_b) ?>" class="mt-4 w-full lg:mt-10 rounded-lg shadow-xl dark:shadow-gray-800" alt="about" />
            <?php else: ?>
                <img src="./src/assets/image/chae-2.jpg" class="mt-4 w-full lg:mt-10 rounded-lg shadow-xl dark:shadow-gray-800" alt="about" />
            <?php endif; ?>
        </div>
    </div>
</section>