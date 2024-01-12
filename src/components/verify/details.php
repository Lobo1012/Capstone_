<!-- Booking Details -->
<!-- Status will be verified if paid in online, unverified if unpaid online or the payment is walk in, verified or unverified / paid or unpaid you can chose the 2 status message -->
<div class="register-box w-50">
    <div class="card shadow rounded-lg">
        <?php
            // Check if bookings data exists
            if ($booking) {
                $event_name  = htmlspecialchars($booking['event_name']);
                $description  = htmlspecialchars($booking['description']);
                $venue_name = htmlspecialchars($booking['venue_name']);
                $role = htmlspecialchars($booking['role']);
                $organization = htmlspecialchars($booking['organization']);
                $status = htmlspecialchars($booking['status']);
                $start_date = strtotime($booking['start_date']);
                $end_date = strtotime($booking['end_date']);
                $number_of_attendies = $booking['headcount'];
                $event_duration = $booking['event_duration'];
                $reference_number = $booking['book_ref_number'];
                $date_booked = $booking['transaction_date'];
            } else {
                // Provide default or error handling if booking data is not available
                $event_name = $description = $venue_name = $start_date = $end_date = $booked_by = $organization = $status = $number_of_attendies = '';
            }
        ?>
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Event Details</h3>
            <dl class="row h6">
                <dt class="col-sm-3 mt-4">Event name:</dt>
                <dd id="event-name" class="col-sm-9 mt-4 font-weight-normal"><?= ucfirst($event_name) ?></dd>
                <dt class="col-sm-3 mt-2">Description:</dt>
                <dd id="description" class="col-sm-9 mt-2 font-weight-normal"><?= ucfirst($description) ?></dd>
                <dt class="col-sm-3 mt-2">Date:</dt>
                <dd id="date" class="col-sm-9 mt-2 font-weight-normal">
                <?php echo date('M d', $start_date);
                            if ($start_date === $end_date) {
                                echo ', ' . date('Y', $start_date);
                            } elseif (date('M Y', $start_date) === date('M Y', $end_date)) {
                                echo ' - ' . date('d, Y', $end_date);
                            } else {
                                echo ' - ' . date('M d, Y', $end_date);
                            }
                ?></dd>
                <dt class="col-sm-3 mt-2">Time:</dt>
                <dd id="Time" class="col-sm-9 mt-2 font-weight-normal"><?= date('g:i A', strtotime($booking['start_time'])) . ' - ' . date('g:i A', strtotime($booking['end_time'])) ?></dd>
                <dt class="col-sm-3 mt-2">Venue:</dt>
                <dd id="venue" class="col-sm-9 mt-2 font-weight-normal"><?= ucfirst($venue_name) ?></dd>
                <dt class="col-sm-3 mt-2">Booked by:</dt>
                <dd id="end" class="col-sm-9 mt-2 font-weight-normal"><?= ucfirst($role) ?></dd>
                <dt class="col-sm-3 mt-2">Organization:</dt>
                <dd id="end" class="col-sm-9 mt-2 font-weight-normal"><?= ucfirst($organization) ?></dd>
                <dt class="col-sm-3 mt-2">No of attendies:</dt>
                <dd id="end" class="col-sm-9 mt-2 font-weight-normal"><?= $number_of_attendies ?></dd>
                <dt class="col-sm-3 mt-2">Status:</dt>
                <?php if ($status === 'pending'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-warning"><?= ucfirst($status) ?></span></dd>
                <?php elseif ($status === 'scheduled'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-success"><?= ucfirst($status)?></span></dd class="col-sm-9 mt-2 font-weight-normal">
                <?php elseif ($status === 'cancelled'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-secondary"><?= ucfirst($status)?></span></dd class="col-sm-9 mt-2 font-weight-normal">
                <?php elseif ($status === 'unscheduled'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-danger"><?= ucfirst($status)?></span></dd class="col-sm-9 mt-2 font-weight-normal">
                <?php elseif ($status === 'ongoing'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-success"><?= ucfirst($status)?></span></dd class="col-sm-9 mt-2 font-weight-normal">
                <?php elseif ($status === 'ended'): ?>
                    <dd class="col-sm-9 mt-2 font-weight-normal"><span class="badge badge-danger"><?= ucfirst($status)?></span></dd>
                <?php endif; ?>
            </dl>
            
            <!-- Link to homepage -->
            <h6 class="text-center small mt-4">
                <a href="index.php"><i class="bi bi-arrow-left"></i> Back to Verification Page</a>
            </h6>
        </div>
    </div>
</div>