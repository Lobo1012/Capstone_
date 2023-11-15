<!-- Manage customer account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Customer Accounts</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage customer account content -->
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
                                <?php foreach (gerCustomers($pdo) as $customer): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars(strval($customer['customer_id'])) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($customer['first_name']) . ' ' . htmlspecialchars($customer['last_name']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($customer['email']) ?></p></td>

                                        <?php if ($customer['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($customer['status'])) ?></span></p></td>
                                        <?php elseif ($customer['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($customer['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#detailsModal<?= $customer['customer_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editCustomerbtn" data-id="' . $customer['customer_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteCustomer_acc" data-id="' . $customer['customer_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>

                                            <!-- Customer account modal -->
                                            <div class="modal fade" id="detailsModal<?= $customer['customer_id'] ?>">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title"><b>Customer Account Details</b></h4>
                                                        </div>

                                                        <div class="modal-body text-center">
                                                        <?php if ($customer['photo'] !== 'N/A'): ?>
                                                                <img src="../../src/uploads/customer/<?= htmlspecialchars(strval($customer['customer_id'])) . '/' . htmlspecialchars($customer['photo']) ?>" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Customer">
                                                            <?php else: ?>
                                                                <img src="../assets/image/profile.jpg" class="img-fluid mt-3 rounded-sm" width="150px" height="150px" alt="Customer">
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="modal-body clearfix">
                                                            <dl class="row h6">
                                                                <dt class="col-sm-3">First Name: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['first_name']) ?></dd>
                                                                <dt class="col-sm-3">Last Name: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['last_name']) ?></dd>
                                                                <dt class="col-sm-3">Email: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['email']) ?></dd>
                                                                <dt class="col-sm-3">Contact Number: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['phone']) ?></dd>
                                                                <dt class="col-sm-3">Address: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['address']) ?></dd>
                                                                <dt class="col-sm-3">Role: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['role']) ?></dd>
                                                                <dt class="col-sm-3">Status: </dt>
                                                                <dd class="col-sm-9 font-weight-normal"><?= htmlspecialchars($customer['status']) ?></dd>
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