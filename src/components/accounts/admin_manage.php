<!-- Manage admin account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Admin Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Admin Accounts</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage admin account content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm' id="add-admin-btn"><i class="bi bi-plus-lg"></i> Add Account</button>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Username</h6></th>
                                    <th><h6>Email</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getAdmins($pdo) as $admin): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($admin['admin_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($admin['username']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($admin['email']) ?></p></td>
                                        
                                        <?php if ($admin['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($admin['status'])) ?></span></p></td>
                                        <?php elseif ($admin['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($admin['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $admin['admin_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm" id="admin-edit-btn" data-id="<?= $admin['admin_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm" id="admin-delete-btn" data-id="<?= $admin['admin_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>

                                            <!-- Admin account Display -->
                                            <div class="modal fade" id="detailsModal<?= $admin['admin_id'] ?>">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title"><b>Admin Account Details</b></h4>
                                                        </div>

                                                        <div class="modal-body text-center">
                                                        <?php if ($admin['photo'] !== 'N/A'): ?>
                                                            <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin['admin_id'])) . '/' . htmlspecialchars($admin['photo']) ?>"
                                                                class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Admin">
                                                        <?php elseif ($admin['status'] === 'inactive'): ?>
                                                            <img src="../assets/image/evsu-2.png" class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px"
                                                                height="150px" alt="Admin">
                                                        <?php endif; ?>
                                                        </div>

                                                        <div class="modal-body">

                                                            <dl class="row h6">
                                                                <dt class="col-sm-3">Username: </dt>
                                                                <dd id="username-detail" class="col-sm-9 font-weight-normal">
                                                                    <?= htmlspecialchars($admin['username']) ?>
                                                                </dd>
                                                                <dt class="col-sm-3">Email: </dt>
                                                                <dd id="email-detail" class="col-sm-9 font-weight-normal">
                                                                    <?= htmlspecialchars($admin['email']) ?>
                                                                </dd>
                                                                <dt class="col-sm-3">Contact No: </dt>
                                                                <dd id="phone-detail" class="col-sm-9 font-weight-normal">
                                                                    <?= htmlspecialchars($admin['phone']) ?>
                                                                </dd>
                                                                <dt class="col-sm-3">Role: </dt>
                                                                <dd id="role-detail" class="col-sm-9 font-weight-normal">
                                                                    <?= htmlspecialchars($admin['role']) ?>
                                                                </dd>
                                                                <dt class="col-sm-3">Status: </dt>
                                                                <dd id="status-detail" class="col-sm-9 font-weight-normal">
                                                                    <?= htmlspecialchars($admin['status']) ?>
                                                                </dd>
                                                            </dl>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <!-- Close button -->
                                                            <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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