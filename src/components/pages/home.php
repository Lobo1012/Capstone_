<section class="content bg-image" style="position: relative; background-image: url('./src/assets/image/home-bg.jpg'); background-size: cover; height: 100vh;">

    <!-- Dark overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5);"></div>
    
    <!-- Content with light text -->
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 75vh; position: relative; z-index: 1;">
        <main role="main" class="inner cover text-center">
            <h1 class="cover-heading text-light" style="font-size: 3.3rem; margin-top: 7rem;"><?= htmlspecialchars($page_title) ?></h1>
            <p class="lead text-light"><?= htmlspecialchars($page_hero) ?></p>
            <p class="lead mt-4">
                <a href="./src/schedules/index.php" class="btn btn-primary">Explore schedules</a>
            </p>
        </main>
    </div>
</section>