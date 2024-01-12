<!-- Requests header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Cancelled bookings</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></p></i></li>
                    <li class="breadcrumb-item active"><p class="small">Cancelled bookings</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>
    
<!-- Requests content -->
<section class="content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card shadow">                        
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th><h6>Id</h6></th>
                                        <th><h6>Ref. No.</h6></th>
                                        <th><h6>Venue</h6></th>
                                        <th><h6>Date</h6></th>
                                        <th><h6>Time</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach (getCustomerCancelledBookings($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>
                                            <?php $status = $booking['status'];?>
                                            <td><p class="small"><?= htmlspecialchars($booking['book_ref_number']) ?></p></td>
                                            <!-- <td><p class="small"><?//=$booking['event_name']?></td> -->
                                            <td><p class="small"><?=$booking['venue_name']?></p></td>
                                            <td>
                                                <p class="small">
                                                    <?php
                                                    $start_date = strtotime($booking['start_date']);
                                                    $end_date = strtotime($booking['end_date']);

                                                    echo date('M d', $start_date);

                                                    if ($start_date === $end_date) {
                                                        // If start date and end date are the same
                                                        echo ', ' . date('Y', $start_date);
                                                    } elseif (date('M Y', $start_date) === date('M Y', $end_date)) {
                                                        // If start date and end date are in the same month
                                                        echo ' - ' . date('d, Y', $end_date);
                                                    } else {
                                                        // If start date and end date are in different months
                                                        echo ' - ' . date('M d, Y', $end_date);
                                                    }
                                                    ?>
                                                </p>
                                            </td>
                                            <td><p class="small"><?= date('g:i A', strtotime($booking['start_time'])) . ' - ' . date('g:i A', strtotime($booking['end_time'])) ?></p></td>

                                            <?php if ($status === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'scheduled'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'cancelled'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'unscheduled'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'ongoing'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'ended'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php endif; ?>

                                            <td>
                                                <?php if ($status === 'pending'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-default btn-sm showCancelCustomerBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-x-lg" title="Cancel Booking"></i></button>
                                                <?php elseif ($status === 'cancelled'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-danger btn-sm reasonCancelationBtn" data-id="<?= $booking_id ?>" title="Notice of Cancellation"><i class="bi bi-exclamation-lg"></i></button>
                                                <?php elseif ($status === 'scheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <!-- <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/customerContract.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & booking_id= <?= $booking_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a> -->
                                                    <button class="btn btn-primary btn-sm editCustomerSchedulebtn" data-id="<?= $booking_id ?>" title="Edit Schedule"><i class="bi bi-pen-fill"></i></button>
                                                <?php elseif ($status === 'ongoing'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php elseif ($status === 'ended'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php endif; ?>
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