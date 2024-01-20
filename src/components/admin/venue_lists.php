<!-- Manage Venue Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Manage Venue</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Manage Venue</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage Venue content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <button type="button" class="btn btn-primary btn-sm" id="addVenueBtn"><i class="bi bi-plus-lg"></i> Add venue</button>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Price Per Hour</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayVenueNames($pdo) as $venue): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($venue['venue_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($venue['venue_name']) ?></p></td>
                                        <td><p class="small">₱<?= htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) ?></p></td>

                                        <?php
                                            $status = htmlspecialchars($venue['status']);

                                            if ($venue['status'] === 'available') {
                                                echo '<td><p class="small text-success">'. $status .'</p></td>';
                                            } elseif ($venue['status'] === 'not-available') {
                                                echo '<td><p class="small text-danger">'. $status .'</p></td>';
                                            }   elseif ($venue['status'] === 'under-maintenance') {
                                                echo '<td><p class="small text-warning">'. $status .'</p></td>';
                                            } else {
                                                echo '<td><p class="small">' . $status . '</p></td>';
                                            }
                                        ?>

                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $venue['venue_id'] ?>" title="View Venue"><i class="bi bi-image"></i></button>
                                            <button class="btn btn-primary btn-sm editVenuebtn" data-id="<?= $venue['venue_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteVenuebtn" data-id="<?= $venue['venue_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Venue photo modal -->
                                    <div class="modal fade" id="detailsModal<?= $venue['venue_id'] ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Venue Details</b></h4>
                                                </div>

                                                <div class="modal-body">
                                                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                                        <ol class="carousel-indicators">
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                                                        </ol>
                                                        <div class="carousel-inner">
                                                            <div class="carousel-item active">
                                                            <?php if ($venue['main_photo'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['main_photo']) ?>" class="img-fluid mt-1 rounded-lg" style="cursor:pointer" width="500px" height="500px" alt="Venue">
                                                            <?php else: ?>
                                                                <?= 'empty' ?>
                                                            <?php endif; ?>
                                                                <div class="carousel-caption d-none d-md-block">
                                                                    <h5>Main Photo</h5>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item">
                                                            <?php if ($venue['photo_1'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_1']) ?>" class="img-fluid mt-1 rounded-lg" style="cursor:pointer" width="500px" height="500px" alt="Venue">
                                                            <?php else: ?>
                                                                <?= 'empty' ?>
                                                            <?php endif; ?>
                                                                <div class="carousel-caption d-none d-md-block">
                                                                    <h5>Photo 1</h5>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item">
                                                            <?php if ($venue['photo_2'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_2']) ?>" class="img-fluid mt-1 rounded-lg" style="cursor:pointer" width="500px" height="500px" alt="Venue">
                                                            <?php else: ?>
                                                                <?= 'empty' ?>
                                                            <?php endif; ?>
                                                                <div class="carousel-caption d-none d-md-block">
                                                                    <h5>Photo 2</h5>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item">
                                                            <?php if ($venue['photo_3'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_3']) ?>" class="img-fluid mt-1 rounded-lg" style="cursor:pointer" width="500px" height="500px" alt="Venue">
                                                            <?php else: ?>
                                                                <?= 'empty' ?>
                                                            <?php endif; ?>
                                                                <div class="carousel-caption d-none d-md-block">
                                                                    <h5>Photo 3</h5>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button class="carousel-control-prev" type="button" data-target="#carouselExampleIndicators" data-slide="prev">
                                                            <span aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                                                            <span class="sr-only">Previous</span>
                                                        </button>
                                                        <button class="carousel-control-next" type="button" data-target="#carouselExampleIndicators" data-slide="next">
                                                            <span aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                                                            <span class="sr-only">Next</span>
                                                        </button>
                                                    </div>
                                                    <dl class="row h6 mt-4">
                                                        <dt class="col-sm-3 mb-3">Venue Name</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['venue_name']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Location</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['location']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Contact</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['contact']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Price Per Hour</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3">₱<?= htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Capacity</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['capacity']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Area</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['area']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Amenities</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['amenities']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Restrictions</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['restrictions']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Description</dt>
                                                        <dd class="col-sm-9 font-weight-normal mb-3"><?= htmlspecialchars($venue['description']) ?></dd>
                                                        <dt class="col-sm-3 mb-3">Status</dt>

                                                        <?php
                                                            $status = htmlspecialchars($venue['status']);

                                                            if ($venue['status'] === 'available') {
                                                                echo '<dd class="col-sm-9 text-success font-weight-normal mb-3">'. htmlspecialchars($venue['status']) .'</dd>';
                                                            } elseif ($venue['status'] === 'not-available') {
                                                                echo '<dd class="col-sm-9 text-danger font-weight-normal mb-3">'. htmlspecialchars($venue['status']) .'</dd>';
                                                            }   elseif ($venue['status'] === 'under-maintenance') {
                                                                echo '<dd class="col-sm-9 text-warning font-weight-normal mb-3">'. htmlspecialchars($venue['status']) .'</dd>';
                                                            } else {
                                                                echo '<dd class="col-sm-9 font-weight-normal mb-3">'. htmlspecialchars($venue['status']) .'</dd>';
                                                            }
                                                        ?>
                                                    </dl>
                                                </div>

                                                <div class="modal-footer">
                                                    <!-- Close button -->
                                                    <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>