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
                <div class="card card-outline card-dark shadow">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <button type="button" class="btn btn-primary btn-sm" id="addVenueBtn"><i class="bi bi-plus-lg"></i> Add Venue</button>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Price Per Hour</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayVenueNames($pdo) as $venue): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($venue['venue_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($venue['venue_name']) ?></p></td>
                                        <td><p class="small">₱<?= htmlspecialchars(number_format((float)$venue['price'], 2, '.', ',')) ?></p></td>
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $venue['venue_id'] ?>" title="View Photo"><i class="bi bi-image"></i></button>
                                            <button class="btn btn-primary btn-sm editVenuebtn" data-id="<?= $venue['venue_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteVenuebtn" data-id="<?= $venue['venue_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Venue photo modal -->
                                    <div class="modal fade" id="detailsModal<?= $venue['venue_id'] ?>">
                                        <div class="modal-dialog modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Venue Details</b></h4>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <h5 class="mt-2">Main Photo</h5>
                                                    <?php if ($venue['main_photo'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['main_photo']) ?>" class="img-fluid mt-1 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Venue">
                                                    <?php else: ?>
                                                        <?= 'empty' ?>
                                                    <?php endif; ?>

                                                    <h5 class="mt-2">Photo 1</h5>
                                                    <?php if ($venue['photo_1'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_1']) ?>" class="img-fluid mt-1 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Venue">
                                                    <?php else: ?>
                                                        <?= 'empty' ?>
                                                    <?php endif; ?>

                                                    <h5 class="mt-2">Photo 2</h5>
                                                    <?php if ($venue['photo_2'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_2']) ?>" class="img-fluid mt-1 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Venue">
                                                    <?php else: ?>
                                                        <?= 'empty' ?>
                                                    <?php endif; ?>

                                                    <h5 class="mt-2">Photo 3</h5>
                                                    <?php if ($venue['photo_3'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/venue/<?= htmlspecialchars(strval($venue['venue_id'])) . '/' . htmlspecialchars($venue['photo_3']) ?>" class="img-fluid mt-1 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Venue">
                                                    <?php else: ?>
                                                        <?= 'empty' ?>
                                                    <?php endif; ?>

                                                    <p class="pt-3"><b>Venue Name: </b><?= htmlspecialchars($venue['venue_name']) ?></p>
                                                    <p class="pt-3"><b>Address: </b><?= htmlspecialchars($venue['address']) ?></p>
                                                    <p class="pt-3"><b>Phone Number: </b><?= htmlspecialchars($venue['phone']) ?></p>
                                                    <p class="pt-3"><b>Price Per Hour: </b><?= htmlspecialchars($venue['price']) ?></p>
                                                    <p class="pt-3"><b>Description: </b><?= htmlspecialchars($venue['description']) ?></p>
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