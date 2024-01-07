<section class="content-header">
    <div class="container">
        <div class="row mb-4">
            <div class="col-sm-6">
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
    </div>
</section>
