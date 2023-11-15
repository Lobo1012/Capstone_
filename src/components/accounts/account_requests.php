<!-- Manage department account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department Account Requests</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Department Account Requests</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage department account content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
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
                            <?php foreach (getDepartmentPendingRejected($pdo) as $department): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($department['department_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($department['first_name']) . ' ' . htmlspecialchars($department['last_name']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($department['email']) ?></p></td>

                                        <?php if ($department['status'] === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($department['status'])) ?></span></p></td>
                                        <?php elseif ($department['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($department['status'])) ?></span></p></td>
                                        <?php endif; ?>

                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $department['department_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm approve departmentApproveBtn" data-id="<?= $department['department_id'] ?>" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                                            <button class="btn btn-danger btn-sm approve departmentDisapproveBtn" data-id="<?= $department['department_id'] ?>" title="Disapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteDepartment_acc" data-id="<?= $department['department_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>

                                            <!-- Department account modal -->
                                            <div class="modal fade" id="detailsModal<?= $department['department_id'] ?>">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title"><b>Department Pending Account Details</b></h4>
                                                        </div>

                                                        <div class="modal-body text-center">
                                                            <?php if ($department['photo'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/department/<?= htmlspecialchars(strval($department['department_id'])) . '/' . htmlspecialchars($department['photo']) ?>" class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Department">
                                                            <?php else: ?>
                                                                <img src="../assets/image/evsu-2.png" class="img-fluid mt-3 rounded-sm" style="cursor:pointer" width="150px" height="150px" alt="Department">
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="modal-body">
                                                            <dl class="row h6">
                                                                <dt class="col-sm-3">First Name: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['first_name']) ?></dd>
                                                                <dt class="col-sm-3">Last Name: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['last_name']) ?></dd>
                                                                <dt class="col-sm-3">Email: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['email']) ?></dd>
                                                                <dt class="col-sm-3">Contact Number: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['phone']) ?></dd>
                                                                <dt class="col-sm-3">Department: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['department_name']) ?></dd>
                                                                <dt class="col-sm-3">Role: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['role']) ?></dd>
                                                                <dt class="col-sm-3">Status: </dt>
                                                                <dd class="col-sm-9 font-weight-normal pb-2"><?= htmlspecialchars($department['status']) ?></dd>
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