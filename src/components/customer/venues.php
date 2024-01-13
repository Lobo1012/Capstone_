<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Venues</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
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
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title"><?= htmlspecialchars($venue['venue_name']) ?></h5>
                                    <?php
                                        $status = htmlspecialchars($venue['status']);
                                        $statusClass = '';

                                        if ($venue['status'] === 'available') {
                                            $statusClass = 'badge badge-success';
                                        } elseif ($venue['status'] === 'not-available') {
                                            $statusClass = 'badge badge-danger';
                                        } elseif ($venue['status'] === 'under-maintenance') {
                                            $statusClass = 'badge badge-warning';
                                        }

                                        echo '<p class="card-text ' . $statusClass . '">' . $status . '</p>';
                                    ?>
                                </div>
                                
                                <p class="card-text">₱<?= htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) ?> per hour</p>
                                
                                <?php
                                    if ($venue['status'] === 'not-available' || $venue['status'] === 'under-maintenance') {
                                        echo '<button type="button" class="btn btn-primary" disabled>More details</button>';
                                    } else {
                                        if (isset($_GET['selected_venue'])) {
                                            echo '<a href="../customer/details.php?venue_id=' . htmlspecialchars($venue['venue_id']) . '" type="button" class="btn btn-primary">More details</a>';
                                        } else {
                                            echo '<a href="../customer/details.php?venue_id=' . htmlspecialchars($venue['venue_id']) . '" type="button" class="btn btn-primary">More details</a>';
                                        }
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>