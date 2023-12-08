<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Unpaid List</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Unpaid List</p></li>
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
                        <a href="../components/core/admin/excel_reports/customer_bookings.php" title="Customer Bookings Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                    <table id="example" class="table">
                        <thead>
                            <tr>
                                <th><h6>ID</h6></th>
                                <th><h6>Event Name</h6></th>
                                <th><h6>Reference No.</h6></th>
                                <th><h6>Total Amount</h6></th>
                                <th><h6>Booked By</h6></th>
                                <th><h6>Payment Status</h6></th>
                                <th><h6>Action</h6></th>
                            </tr>
                            </thead>
                                <tbody>
                                    <tr>
                                        <td><p class="small">1</p></td>
                                        <td><p class="small">Test Event</p></td>
                                        <td><p class="small">69124354</p></td>
                                        <td><p class="small">20000</p></td>
                                        <td><p class="small">Jhon Lobo</p></td>
                                        <td><p class="small"><span class="badge badge-danger">Unpaid</p></td>
                                        <td>    
                                            <button class="btn btn-secondary btn-sm cashierViewUnpaid" title="Details"><i class="bi bi-search"></i></button>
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