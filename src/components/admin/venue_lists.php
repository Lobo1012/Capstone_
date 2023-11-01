    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3>Manage Venue</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="../admin/manage_venue"><p class="small">Home</p></a></li>
                        <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                        <li class="breadcrumb-item active"><p class="small">Manage Venue</p></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header">
                            <h3 class="card-title"></h3>
                            <button type="button" class="btn btn-primary btn-sm" id="addVenueBtn"><i class="bi bi-plus-lg"></i> Add Venue</button>
                        </div>
                        <!-- /.card-header -->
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
                                <?php foreach (displayVenueNames($pdo) as $venue) : ?>
                                <tr>
                                    <td><p class="small"><?= htmlspecialchars($venue['venue_id']) ?></p></td>
                                    <td><p class="small"><?= htmlspecialchars($venue['venue_name']) ?></p></td>
                                    <td><p class="small"><?= htmlspecialchars($venue['price']) ?></p></td>
                                    <td>
                                        <button class='btn btn-primary btn-sm editVenuebtn' data-id='<?= $venue['venue_id'] ?>' title="Edit"><i class="bi bi-pen-fill"></i></button>
                                        <button class='btn btn-danger btn-sm deleteVenuebtn' data-id='<?= $venue['venue_id'] ?>' title="Delete"><i class="bi bi-trash-fill"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>