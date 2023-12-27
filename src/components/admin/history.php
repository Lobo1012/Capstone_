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

                                        <!-- History delete modal -->
                                        <div class="modal fade" id="detailsModal<?= $history['history_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="delete-history" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title" id="delete-history"><b>Delete History</span></span></b></h4>
                                                    </div>

                                                    <div class="modal-body">
                                                        <form action="../components/core/admin/history/history_delete.php" id="delete-form" method="post">
                                                            <input type="hidden" name="delete-id" value="<?= htmlspecialchars($history['history_id']) ?>">
                                                        </form>
                                                        <h5 class="bold description">Are you sure you want to delete this history?</h5>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <!-- No button -->
                                                        <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                                        <!-- Yes Button -->
                                                        <button class="btn btn-danger btn-sm" form="delete-form">Delete</button>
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