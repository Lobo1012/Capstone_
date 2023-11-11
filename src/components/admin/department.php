<!-- Department header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Department</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <button type="button" class="btn btn-primary btn-sm" id="addDepartmentBtn"><i class="bi bi-plus-lg"></i> Add Department</button>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Department</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><p class="small">1</p></td>
                                    <td><p class="small">Engineering</p></td>
                                    <td>
                                        <button class='btn btn-primary btn-sm editDepartmentbtn' title="Edit"><i class="bi bi-pen-fill"></i></button>
                                        <button class='btn btn-danger btn-sm deleteDepartmentbtn' title="Delete"><i class="bi bi-trash-fill"></i></button>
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