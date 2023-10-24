<<<<<<< HEAD:src/components/admin/booking_list.php
<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Bookings List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Booking List</li>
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                    <!-- Display bookings -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
=======
<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Bookings List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Bookings List</li>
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
                        <h3 class="card-title">$??</h3>
                    </div>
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                    <?php displayUserBookingsToAdmin($pdo) ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
>>>>>>> parent of e8cf8ab (folder, file, code rename and fixes.):src/components/admin/bookings.php
</section>