<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Venues</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../department/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Venues</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Display Venues -->
<?php if (isVenueEmpty($pdo) === true): ?>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 75vh;">
        <h6 class="text-muted text-center">There are no venues available at this time. Please check back later for updates.</h6>
    </div>
<?php else: ?>
<section class="content">
    <div class="container">
        <div class="row">
            <?php foreach (displayVenueNames($pdo) as $venue): ?>
                <div class="col-sm-4">
                    <div class="card rounded-lg shadow">
                        <img src="../uploads/venue/<?= htmlspecialchars($venue['venue_id']) . '/' . htmlspecialchars($venue['main_photo']) ?>" class="card-img-top rounded-top" width="500px" height="250px" alt="venues" />
                        <div class="card-body">
                            <h5 class="card-title mb-2"><?= htmlspecialchars($venue['venue_name']) ?></h5>
                            <p class="card-text">₱<?= htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) ?> per hour</p>
                            <a href="../department/details.php?venue_id=<?= htmlspecialchars($venue['venue_id']) ?>" type="button" class="btn btn-primary">More details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>