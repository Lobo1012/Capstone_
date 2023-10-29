<!-- Manage admin account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Admin Accounts</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Admin Accounts</li>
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
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Photo</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayAdmin($pdo) as $admin) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($admin['admin_id']) ?></td>
                                        <td><?= htmlspecialchars($admin['username']) ?></td>
                                        <td>
                                            <img src='../assets/image/profile.jpg' class="img-fluid rounded-sm" width='30px' height='30px'>
                                        </td>
                                        <td><?= htmlspecialchars($admin['email']) ?></td>

                                        <!-- // Checks the status of the approval and displays a badge with the corresponding color. -->
                                        <?php if ($admin['status'] === 'active'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($admin['status'])) ?></span></td>
                                        <?php elseif ($admin['status'] === 'inactive'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($admin['status'])) ?></span></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm" id="admin-details-btn" data-id="<?= $admin['admin_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm" id="admin-edit-btn" data-id="<?= $admin['admin_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm" id="admin-delete-btn" data-id="<?= $admin['admin_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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