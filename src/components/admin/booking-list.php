<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Booking List</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Booking List</p></li>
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
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Iterates over the approval requests and displays them in a table. -->
                                <?php foreach(displayBookings($pdo) as $booking): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($booking['event_name']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($booking['venue_name']) ?></p></td>
                                        <!-- <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) ?></p></td> -->
                                        <!-- <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) ?></p></td> -->
                                        <td><p class="small"><?= htmlspecialchars($booking['bookedBy']) ?></p></td>
                                        <td>    
                                            <button class="btn btn-secondary btn-sm booking-details" data-id="<?= $booking['booking_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-danger btn-sm booking-delete" data-id="<?= $booking['booking_id'] ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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
</section>