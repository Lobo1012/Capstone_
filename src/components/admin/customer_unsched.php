<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Pending Schedule</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Pending Schedule</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Bookings content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header">
                        <a href="" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <th><p class="small">Test</p></th>
                                <th><p class="small">Test</p></th>
                                <th><p class="small">Test</p></th>
                                <th><p class="small">Test</p></th>
                                <th><p class="small"><span class="badge badge-warning">Pending</p></th>
                                <th>
                                    <button class='btn btn-secondary btn-sm detailsPendingbtn' title="Details"><i class="bi bi-search"></i></button>
                                    <button class='btn btn-primary btn-sm acceptUnpaidbtn' title="Accept"><i class="bi bi-check2"></i></button>
                                    <button class='btn btn-danger btn-sm cancelUnpaidbtn' title="Cancel"><i class="bi bi-x-lg"></i></button>
                                </th>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>