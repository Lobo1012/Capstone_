<!-- Manage approver account -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Approver Accounts</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Approver Accounts</li>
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
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Photo</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayApprover($pdo) as $approver) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($approver['approver_id']) ?></td>
                                        <td><?= htmlspecialchars($approver['first_name']) . ' ' . htmlspecialchars($approver['last_name']) ?></td>
                                        <td>
                                            <img src='../assets/image/profile.jpg' class="img-fluid rounded-sm" width='30px' height='30px'>
                                        </td>
                                        <td><?= htmlspecialchars($approver['email']) ?></td>
                                        <!-- <td><?= htmlspecialchars($approver['phone']) ?></td> -->
                                        <!-- <td><img src="../assets/image/<?= $approver['profile'] ?>" w-15 h-15/></td> -->
                                        <!-- <td><?= htmlspecialchars($approver['role']) ?></td> -->

                                        <!-- // Checks the status of the approval and displays a badge with the corresponding color. -->
                                        <?php if ($approver['status'] === 'active'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></td>
                                        <?php elseif ($approver['status'] === 'inactive'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approver['status'])) ?></span></td>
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