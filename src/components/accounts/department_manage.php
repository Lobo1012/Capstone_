<!-- Manage department account header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Department Accounts</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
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
                        <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i> Add account</button>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Profile</th>
                                    <th>Department Name</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>Michael</td>
                                    <td>Lobo</td>
                                    <td>denniskate143@gmail.com</td>
                                    <td>09123456789</td>
                                    <td>$image</td>
                                    <td>Computer Studies Department</td>
                                    <td>Dept head</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                    <td><button class='btn btn-secondary btn-sm details_acc'><i class="bi bi-search"></i></button>
                                        <button class='btn btn-primary btn-sm edit_acc'><i class="bi bi-pen-fill"></i></button>
                                        <button class='btn btn-danger btn-sm delete_acc'><i class="bi bi-trash-fill"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>