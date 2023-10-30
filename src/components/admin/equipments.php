<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Equipments</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="../admin/home.php">Home</a></li>
                        <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                        <li class="breadcrumb-item active">Equipments</li>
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
                            <button type="button" class="btn btn-primary btn-sm" id="addEquipmentBtn"><i class="bi bi-plus-lg"></i> Add Equipment</button>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Item no.</th>
                                        <th>Equipment</th>
                                        <th>Photo</th>
                                        <th>Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach (displayEquipmentNames($pdo) as $equipment) : ?>
                                <tr>
                                    <td><?= $equipment['equipment_id'] ?></td>
                                    <td><?= $equipment['equipment_name'] ?></td>
                                    <td>
                                        <img src='../assets/image/profile.jpg' class="img-fluid rounded-sm" width='30px' height='30px'>
                                    </td>
                                    <td><?= $equipment['price'] ?></td>
                                    <td>
                                        <button class='btn btn-primary btn-sm editEquipmentbtn' data-id='<?= $equipment['equipment_id'] ?>' title="Edit"><i class="bi bi-pen-fill"></i></button>
                                        <button class='btn btn-danger btn-sm deleteEquipmentbtn' data-id='<?= $equipment['equipment_id'] ?>' title="Delete"><i class="bi bi-trash-fill"></i></button>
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