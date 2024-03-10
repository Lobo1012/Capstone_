<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department Booking Reports</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Reports</p></li>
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
                <div class="card shadow">
                    <div class="card-header">
                        <form action="" id="filter-form">
                            <h4>Date Range</h4>
                            <div class="row align-items-end">
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date-from" class="control-label">From</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date-from" id="date-from" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date-to" class="control-label">Until</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date-to" id="date-to" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="status" class="control-label">Status</label>
                                        <select class="form-control form-control-sm rounded-0" name="status" id="status" required="required">
                                            <option value="">Select Status</option>
                                            <option value="ongoing">Ongoing</option>
                                            <option value="scheduled">Incoming</option>
                                            <option value="ended">Ended</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <button class="btn btn-sm btn-flat btn-primary"><i class="bi bi-filter"></i> Filter</button>
                                </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Ref. Number</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Event Date</h6></th>
                                    <th><h6>Venue</h6></th>
                                    <th><h6>Status</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                    <tr>
                                        <td><p class="small"></p></td>
                                        <td><p class="small"></p></td>
                                        <td><p class="small"></p></td>
                                        <td><p class="small"></p></td>
                                        <td><p class="small"></p></td>
                                            <td><p class="small"><span class="badge badge-warning"></span></p></td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
