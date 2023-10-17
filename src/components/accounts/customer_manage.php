<!-- Manage customer account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Customer Accounts</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Customer Accounts</li>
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
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <!-- <th>Profile</th> -->
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach (displayCustomer($pdo) as $customer) : ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['customer_id']) ?></td>
                                    <td><?= htmlspecialchars($customer['first_name']) ?> <?= $customer['last_name'] ?></td>
                                    <td><?= htmlspecialchars($customer['email']) ?></td>
                                    <td><?= htmlspecialchars($customer['phone']) ?></td>
                                    <!-- <td><img src="../assets/image/<?= $customer['profile'] ?>" w-15 h-15/></td> -->
                                    <td><?= htmlspecialchars($customer['role']) ?></td>

                                    <!-- // Checks the status of the approval and displays a badge with the corresponding color. -->
                                    <?php
                                    if ($customer['status'] === 'active') 
                                    {?>
                                        <td><span class="badge badge-success"><?= htmlspecialchars($customer['status']) ?></span></td>
                                    <?php
                                    }elseif ($customer['status'] === 'inactive') 
                                    {?>
                                        <td><span class="badge badge-danger"><?= htmlspecialchars($customer['status']) ?></span></td>
                                    <?php
                                    }
                                    ?>
                                    <td>
                                            <button class="btn btn-secondary btn-sm customer_details" data-id='<?= $customer['customer_id'] ?>'><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm editCustomerbtn" data-id='<?= $customer['customer_id'] ?>'><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm deleteCustomer_acc" data-id='<?= $customer['customer_id'] ?>'><i class="bi bi-trash-fill"></i></button>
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