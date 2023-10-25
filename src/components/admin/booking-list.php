<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Booking List</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php">Home</a></li>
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
                                    <th>Id</th>
                                    <th>Event Name</th>
                                    <th>Venue Name</th>
                                    <th>Event Started</th>
                                    <th>Event Ended</th>
                                    <th>Booked By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Iterates over the approval requests and displays them in a table. -->
                                <?php foreach(displayBookings($pdo) as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                                        <td><?= htmlspecialchars($booking['event_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['venue_name']) ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) ?></td>
                                        <td><?= htmlspecialchars($booking['bookedBy']) ?></td>
                                        <td>    
                                            <button class="btn btn-secondary btn-sm booking-details" data-id="<?= $booking['booking_id'] ?>"><i class="bi bi-search"></i> Details</button>
                                            <button class="btn btn-danger btn-sm booking-delete" data-id="<?= $booking['booking_id'] ?>"><i class="bi bi-trash-fill"></i> Delete</button>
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