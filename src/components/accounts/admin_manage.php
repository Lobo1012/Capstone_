<!-- Manage Admin Accounts Header -->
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

<!-- Manage Admin Account Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm' id="add-admin-btn"><i class="bi bi-plus-lg"></i> Add Admin</button>
                        <a href="../components/core/admin/excel_reports/admin_accounts.php" class="btn btn-default btn-sm"><i class="bi bi-filetype-csv"></i> Export</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Username</h6></th>
                                    <th><h6>Email</h6></th>
                                    <th><h6>Phone Number</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getAdmins($pdo) as $admin): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($admin['admin_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($admin['username']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($admin['email']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($admin['phone']) ?></p></td>
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $admin['admin_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm" id="admin-edit-btn" data-id="<?= $admin['admin_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm" id="admin-delete-btn" data-id="<?= $admin['admin_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Admin Account Details Modal -->
                                    <div class="modal fade" id="detailsModal<?= $admin['admin_id'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Admin Account Details</b></h4>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <?php if ($admin['photo'] !== 'N/A'): ?>
                                                <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin['admin_id'])) . '/' . htmlspecialchars($admin['photo']) ?>" class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Admin">
                                                    <?php else: ?>
                                                <img src="../assets/image/profile.jpg" class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Admin">
                                                    <?php endif; ?>
                                                </div>

                                                <div class="modal-body">
                                                    <dl class="row h6">
                                                        <dt class="col-sm-3">First Name</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['first_name']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">M. I.</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['middle_initial']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">Last Name</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['last_name']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">Username</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['username']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">Email</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['email']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">Phone Number</dt>
                                                        <dt class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars($admin['phone']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">Role</dt>
                                                        <dd class="col-sm-9 font-weight-normal">
                                                            <?= htmlspecialchars(ucfirst($admin['role'])) ?>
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
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>