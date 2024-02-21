<!-- Manage office account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Office Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Office Accounts</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage office account content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm addOfficebtn'><i class="bi bi-plus-lg"></i> Add Account</button>
                        <a href="../components/core/admin/excel_reports/office_accounts.php" class="btn btn-default btn-sm"><i class="bi bi-filetype-csv"></i> Export</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Name</h6></th>
                                    <th><h6>Email</h6></th>
                                    <th><h6>Phone Number</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getOfficeUsers($pdo) as $office): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($office['office_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars(ucfirst($office['first_name'])) . ' ' . htmlspecialchars(ucfirst($office['last_name'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($office['email']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($office['phone']) ?></p></td>
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $office['office_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editOfficebtn" data-id="<?= $office['office_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteOffice_acc" data-id="<?= $office['office_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>

                                    <!-- Office account modal -->
                                    <div class="modal fade" id="detailsModal<?= $office['office_id'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><b>Office Account Details</b></h4>
                                                </div>

                                                <div class="modal-body text-center">
                                                <?php if ($office['photo'] !== 'N/A'): ?>
                                                    <img src="../../src/uploads/office/<?= htmlspecialchars(strval($office['office_id'])) . '/' . htmlspecialchars($office['photo']) ?>" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Office">
                                                <?php else: ?>
                                                    <img src="../assets/image/profile.jpg" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Office">
                                                <?php endif; ?>
                                                </div>

                                                <div class="modal-body clearfix">
                                                    <dl class="row h6">
                                                        <dt class="col-sm-3">Full Name</dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars(ucfirst($office['first_name'])) .' '. htmlspecialchars(ucfirst($office['last_name'])) ?></dd>
                                                            <dt class="col-sm-3">Email</dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($office['email']) ?></dd>
                                                            <dt class="col-sm-3">Phone Number</dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($office['phone']) ?></dd>
                                                            <dt class="col-sm-3">Office</dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars(ucfirst($office['office_name'])) ?></dd>
                                                            <dt class="col-sm-3">Role</dt>
                                                            <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars(ucfirst($office['role'])) ?></dd>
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