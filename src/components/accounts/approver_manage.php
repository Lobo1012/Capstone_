<!-- Manage approver account -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Approver Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php"><p class="small">Home</p></a></li>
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
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Name</h6></th>
                                    <th><h6>Photo</h6></th>
                                    <th><h6>Email</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayApprover($pdo) as $approver) : ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($approver['approver_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approver['first_name']) . ' ' . htmlspecialchars($approver['last_name']) ?></p></td>
                                        <td>
                                            <img src='../assets/image/profile.jpg' class="img-fluid rounded-sm" width='30px' height='30px'>
                                        </td>
                                        <td><p class="small"><?= htmlspecialchars($approver['email']) ?></p></td>
                                        <!-- <td><p class="small"><?= htmlspecialchars($approver['phone']) ?></p></td> -->
                                        <!-- <td><img src="../assets/image/<?= $approver['profile'] ?>" w-15 h-15/></td> -->
                                        <!-- <td><p class="small"><?= htmlspecialchars($approver['role']) ?></p></td> -->

                                        <!-- // Checks the status of the approval and displays a badge with the corresponding color. -->
                                        <?php if ($approver['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></p></td>
                                        <?php elseif ($approver['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        <td>
                                            <button class="btn btn-secondary btn-sm approver_details" data-id="<?= $approver['approver_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editApproverbtn" data-id="<?= $approver['approver_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteApprover_acc" data-id="<?= $approver['approver_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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