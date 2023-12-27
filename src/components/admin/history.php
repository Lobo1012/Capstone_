<!-- History header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>History</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">History</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!--History Section -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Role</h6></th>
                                    <th><h6>Description</h6></th>
                                    <th><h6>Time</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach(getHistory($pdo) as $history): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($history['history_id']) ?></p></td>
                                            <td><p class="small"><?= htmlspecialchars($history['role']) ?></p></td>
                                            <td><p class="small"><?= htmlspecialchars($history['message']) ?></p></td>
                                            <td><p class="small"><?= htmlspecialchars(date('M. d, Y | h:i A', strtotime($history['created_at']))) ?></p></td>
                                            <td><button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#detailsModal<?= $history['history_id'] ?>"><i class="bi bi-trash-fill"></i></button></td>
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