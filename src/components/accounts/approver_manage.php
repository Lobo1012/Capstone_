<!-- Manage approver account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Approver Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Approver Accounts</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage approver account content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm addApproverbtn'><i class="bi bi-plus-lg"></i> Add Account</button>
                        <a href="../components/core/admin/excel_reports/approver_accounts.php" title="Approver accounts Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Name</h6></th>
                                    <th><h6>Email</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getApprovers($pdo) as $approver): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($approver['approver_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approver['first_name']) . ' ' . htmlspecialchars($approver['last_name']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approver['email']) ?></p></td>

                                        <?php if ($approver['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></p></td>
                                        <?php elseif ($approver['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $approver['approver_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editApproverbtn" data-id="<?= $approver['approver_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteApprover_acc" data-id="<?= $approver['approver_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Approver account modal -->
                                    <div class="modal fade" id="detailsModal<?= $approver['approver_id'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Approver Account Details</b></h4>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <?php if ($approver['photo'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/approver/<?= htmlspecialchars(strval($approver['approver_id'])) . '/' . htmlspecialchars($approver['photo']) ?>" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Approver">
                                                    <?php else: ?>
                                                        <img src="../assets/image/profile.jpg" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Approver">
                                                    <?php endif; ?>
                                                </div>

                                                <div class="modal-body">
                                                    <dl class="row h6">
                                                        <dt class="col-sm-3">First Name: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['first_name']) ?></dd>
                                                            <dt class="col-sm-3">Last Name: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['last_name']) ?></dd>
                                                            <dt class="col-sm-3">Email: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['email']) ?></dd>
                                                            <dt class="col-sm-3">Contact No: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['phone']) ?></dd>
                                                            <dt class="col-sm-3">Role: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['role']) ?></dd>
                                                            <dt class="col-sm-3">Status: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($approver['status']) ?></dd>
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