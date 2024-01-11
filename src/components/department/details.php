<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Venue details</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../department/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Venue details</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <li data-target="#carouselExampleIndicators" data-slide-to="<?= $i ?>" <?= ($i === 0) ? 'class="active"' : '' ?>></li>
                <?php endfor; ?>
            </ol>
            <?php if (isset($_GET['venue_id'])): ?>
                <?php $venueId = $_GET['venue_id'] ?>
                <?php $venueDetails = getVenueDetails($pdo, $venueId) ?>
                <?php if ($venueDetails): ?>
                    <div class="carousel-inner rounded-lg">
                        <?php foreach (['main_photo', 'photo_1', 'photo_2', 'photo_3'] as $key => $photo): ?>
                            <?php $photoPath = "../uploads/venue/{$venueId}/{$venueDetails[$photo]}" ?>
                            <div class="carousel-item <?= ($key === 0) ? 'active' : '' ?>">
                                <?php if ($venueDetails[$photo] !== 'N/A'): ?>
                                    <img src="<?= htmlspecialchars($photoPath) ?>" class="img-fluid mt-1 rounded-lg" alt="Venue">
                                <?php else: ?>
                                    <?= 'empty' ?>
                                <?php endif; ?>
                                <div class="carousel-caption d-none d-md-block">
                                    <h5><?= ucfirst($photo) ?></h5>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators" data-slide="prev">
                <span aria-hidden="true"><i class="bi bi-chevron-left text-dark"></i></span>
                <span class="sr-only">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators" data-slide="next">
                <span aria-hidden="true"><i class="bi bi-chevron-right text-dark"></i></span>
                <span class="sr-only">Next</span>
            </button>
        </div>
        <h2 class="mt-3"><?= htmlspecialchars($venueDetails['venue_name']) ?></h2>
        <h6 class="mt-3"><i class="bi bi-geo-alt-fill"></i> Location: <?= htmlspecialchars($venueDetails['location']) ?></h6>
        <h6 class="mt-3"><i class="bi bi-telephone-fill"></i> Contact no: <?= htmlspecialchars($venueDetails['contact']) ?></h6>
        <h6 class="mt-3"><i class="bi bi-tag-fill"></i> Price: <?= htmlspecialchars(number_format((float)$venueDetails['price'], 2, '.', ',')) ?> per hour</h6>
        <h6 class="mt-3"><i class="bi bi-question-circle-fill"></i> Description: <?= htmlspecialchars($venueDetails['description']) ?></h6>
    </div>
</section>