<!-- Booking header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Bookings</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">My Bookings</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Booking content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header ">
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i>Book</button>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Event Name</th>
                                        <th>Venue</th>
                                        <th>Equipments</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getDepartmentBookingById($pdo) as $booking): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                                            <?php $request_id = $booking['deptRequest_id']?>
                                            <?php foreach (getDepartmentRequestById( $pdo, $request_id)as $request): ?>
                                                <td><?= htmlspecialchars($request['event_name']) ?></td>
                                                <td><?= htmlspecialchars($request['venue_name']) ?></td>
                                            <?php endforeach; ?>
                                            <td><?= htmlspecialchars($booking['equipments']) ?></td>
                                            <td>  
                                                <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm deptbook-edit" data-id="<?= $request_id ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                                <button class="btn btn-success btn-sm deptbook-confirm" data-id="<?= $request_id ?>" title="Confirm Booking""><i class="bi bi-check-square-fill" ></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</section>