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
    </div>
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
                    <div class="card-body">
                        <style>
                            .table img {
                                width: 30px;
                                height: 30px;
                                transition: transform 0.3s ease-in-out;
                            }

                            .table img:hover {
                                transform: scale(12);
                            }
                        </style>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Equipment</th>
                                    <th>Price</th>
                                    <th>Photo</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayEquipmentNames($pdo) as $equipment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($equipment['equipment_id']) ?></td>
                                        <td><?= htmlspecialchars($equipment['name']) ?></td>
                                        <td><?= htmlspecialchars($equipment['price']) ?></td>
                                        <td>
                                            <?php foreach (displayEquipmentPhotos($pdo) as $img): ?>
                                                <img src="<?= '../../src/uploads/equipments/' . htmlspecialchars($equipment['equipment_id']) . '/' . htmlspecialchars($img['image_file_name']) ?>" class="img-fluid rounded-sm" width="30px" height="30px" alt="equipment">
                                            <?php endforeach; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary btn-sm editEquipmentbtn" data-id="<?= htmlspecialchars($equipment['equipment_id']) ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteEquipmentbtn" data-id="<?= htmlspecialchars($equipment['equipment_id']) ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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