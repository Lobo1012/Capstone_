<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>My Bookings</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                        <li class="breadcrumb-item active">My Bookings</li>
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
                        <div class="card-header ">
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i> Book</button>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Organization</th>
                                        <th>Description</th>
                                        <th>Venue</th>
                                        <th>Event Started</th>
                                        <th>Event Ended</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Test event 1</td>
                                        <td>JLK</td>
                                        <td>Mobile legends tournament</td>
                                        <td>Function Hall</td>
                                        <td>2023-31-8 21:39:20</td>
                                        <td>2023-2-9 09:00:32</td>
                                    </tr>
                                    <tr>
                                        <td>Test event 2</td>
                                        <td>USF</td>
                                        <td>Basketball tournament</td>
                                        <td>Sports Court</td>
                                        <td>2023-31-8 21:39:20</td>
                                        <td>2023-2-9 09:00:32</td>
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