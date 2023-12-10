<!-- Manage cashier account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Cashier Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Cashier Accounts</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage cashier account content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm addCashierbtn'><i class="bi bi-plus-lg"></i> Add Account</button>
                        <a href="../components/core/admin/excel_reports/cashier_accounts.php" title="Cashier Accounts Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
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
                                <?php foreach (getCashiers($pdo) as $cashier): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($cashier['cashier_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($cashier['first_name']) . ' ' . htmlspecialchars($cashier['last_name']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($cashier['email']) ?></p></td>

                                        <?php if ($cashier['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($cashier['status'])) ?></span></p></td>
                                        <?php elseif ($cashier['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($cashier['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $cashier['cashier_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editCashierbtn" data-id="<?= $cashier['cashier_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteCashier_acc" data-id="<?= $cashier['cashier_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Cashier account modal -->
                                    <div class="modal fade" id="detailsModal<?= $cashier['cashier_id'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Cashier Account Details</b></h4>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <?php if ($cashier['photo'] !== 'N/A'): ?>
                                                        <img src="../../src/uploads/cashier/<?= htmlspecialchars(strval($cashier['cashier_id'])) . '/' . htmlspecialchars($cashier['photo']) ?>" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Cashier">
                                                    <?php else: ?>
                                                        <img src="../assets/image/profile.jpg" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Cashier">
                                                    <?php endif; ?>
                                                </div>

                                                <div class="modal-body">
                                                    <dl class="row h6">
                                                        <dt class="col-sm-3">First Name: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['first_name']) ?></dd>
                                                            <dt class="col-sm-3">Last Name: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['last_name']) ?></dd>
                                                            <dt class="col-sm-3">Email: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['email']) ?></dd>
                                                            <dt class="col-sm-3">Contact No: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['phone']) ?></dd>
                                                            <dt class="col-sm-3">Role: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['role']) ?></dd>
                                                            <dt class="col-sm-3">Status: </dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($cashier['status']) ?></dd>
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