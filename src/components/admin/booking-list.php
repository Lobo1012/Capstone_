<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Booking List</h1>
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
                                    <th>Id</th>
                                    <th>Event Name</th>
                                    <!-- <th>Event Type</th> -->
                                    <!-- <th>Organization</th> -->
                                    <!-- <th>Description</th> -->
                                    <th>Venue Name</th>
                                    <th>Event Started</th>
                                    <th>Event Ended</th>
                                    <th>Booked By</th>
                                    <!-- <th>Role</th> -->
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Iterates over the approval requests and displays them in a table. -->
                                <?php foreach(displayBookings($pdo) as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                                        <td><?= htmlspecialchars($booking['event_name']) ?></td>
                                        <td><?//= htmlspecialchars($booking['event_type']) ?></td>
                                        <td><?//= htmlspecialchars($booking['organization']) ?></td>
                                        <td><?//= htmlspecialchars($booking['description']) ?></td>
                                        <td><?= htmlspecialchars($booking['venue_name']) ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_started']))) ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['event_ended']))) ?></td>
                                        <td><?= htmlspecialchars($booking['bookedBy']) ?></td>
                                        <td><?//= htmlspecialchars($booking['role']) ?></td>
                                        <td>    
                                            <button class="btn btn-secondary btn-sm details" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm edit" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm delete" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; 
                                
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>