<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Approval Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                        <li class="breadcrumb-item active">Request List</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header">
                            <h3 class="card-title">Approved by $name</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Organization</th>
                                        <th>Venue</th>
                                        <th>Purpose</th>
                                        <th>Status</th>
                                        <th>Request Duration</th>
                                        <th>Time Requested</th>
                                        <th>Time Approved</th>
                                        <th>Time Rejected</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>JLK</td>
                                        <td>Court</td>
                                        <td>Basketball Training</td>
                                        <td><span class="badge badge-warning">Pending</span></td>
                                        <td>48:00</td>
                                        <td>2023-31-8 21:39:20</td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <button class='btn btn-success btn-sm approve'><i class="bi bi-hand-thumbs-up-fill"></i> Approve</button>
                                            <button class='btn btn-danger btn-sm disapprove'><i class="bi bi-hand-thumbs-down-fill"></i> Disapprove</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>USF</td>
                                        <td>Court</td>
                                        <td>Volleyball Training</td>
                                        <td><span class="badge badge-success">Approved</span></td>
                                        <td>48:00</td>
                                        <td>2023-31-8 21:39:20</td>
                                        <td>2023-2-9 09:00:32</td>
                                        <td></td>
                                        <td>
                                            <button class='btn btn-success btn-sm approve'><i class="bi bi-hand-thumbs-up-fill"></i> Approve</button>
                                            <button class='btn btn-danger btn-sm disapprove'><i class="bi bi-hand-thumbs-down-fill"></i> Disapprove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->