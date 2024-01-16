<!-- Customize page header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Terms and conditions</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <p class="small"><a href="../admin/home.php">Home</p></a>
                    </li>
                    <li class="breadcrumb-item">
                        <p class="small"><i class="bi bi-chevron-right"></i></p>
                    </li>
                    <li class="breadcrumb-item active">
                        <p class="small">Terms and conditions</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Bookings content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <!-- Add button -->
                        <div class="form-group row">
                            <button type="button" class="btn btn-primary btn-sm" id="addTerms"><i class="bi bi-plus-lg"></i>Add T&C</button>
                        </div>

                        <!-- Data table -->
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Title</h6></th>
                                    <th><h6>Description</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($terms_data as $term): ?>
                                    <tr>
                                        <td><p class="small"><?= $term['title'] ?></td>
                                        <td><p class="small"><?= $term['description'] ?></p></td>
                                        <td>
                                            <button class="btn btn-primary btn-sm editTerms" data-id="<?= strval($term['id']) ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteTerms" data-id="<?= strval($term['id']) ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>