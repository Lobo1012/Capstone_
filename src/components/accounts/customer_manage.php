<!-- Manage customer account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Accounts</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php"><p class="small">Home</p></a></li>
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
                    <!-- /.card-header -->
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
                                <?php foreach (displayCustomer($pdo) as $customer) : ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($customer['customer_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($customer['first_name']) . ' ' . htmlspecialchars($customer['last_name']) ?></p></td>
                                        <td>
                                            <img src='../assets/image/profile.jpg' class="img-fluid rounded-sm" width='30px' height='30px'>
                                        </td>
                                        <td><p class="small"><?= htmlspecialchars($customer['email']) ?></p></td>

                                        <!-- Checks the status of the approval and displays a badge with the corresponding color. -->
                                        <?php if ($customer['status'] === 'active'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($customer['status'])) ?></span></p></td>
                                        <?php elseif ($customer['status'] === 'inactive'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($customer['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm customer_details" data-id="<?= $customer['customer_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editCustomerbtn" data-id="<?= $customer['customer_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteCustomer_acc" data-id="<?= $customer['customer_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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