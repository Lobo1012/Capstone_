<!-- Manage department account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Department Accounts</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Department Accounts</li>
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
                    <div class="card-header ">
                        <button class='btn btn-primary btn-sm addDepartmentbtn'><i class="bi bi-plus-lg"></i> Add account</button>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Department</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayDepartments($pdo) as $department) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($department['department_id']) ?></td>
                                        <td><?= htmlspecialchars($department['first_name']) . ' ' . htmlspecialchars($department['last_name']) ?></td>
                                        <td><?= htmlspecialchars($department['email']) ?></td>
                                        <td><?= htmlspecialchars($department['phone']) ?></td>
                                        <td><?= htmlspecialchars($department['department_name']) ?></td>
                                        <!-- <td><img src="../assets/image/<?= $department['profile'] ?>" w-15 h-15/></td> -->
                                        <td><?= htmlspecialchars($department['role']) ?></td>

                                        <!-- // Checks the status of the approval and displays a badge with the corresponding color. -->
                                        <?php if ($department['status'] === 'active'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($department['status'])) ?></span></td>
                                        <?php elseif ($department['status'] === 'inactive'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($department['status'])) ?></span></td>
                                        <?php endif; ?>

                                        <td>
                                            <button class="btn btn-secondary btn-sm department_details" data-id="<?= $department['department_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editDepartmentbtn" data-id="<?= $department['department_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteDepartment_acc" data-id="<?= $department['department_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>