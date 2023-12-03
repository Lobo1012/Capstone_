<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Booking List</h3>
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
                    <div class="card-header">
                        <a href="../components/core/admin/excel_reports/customer_bookings.php" title="Customer Bookings Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                    <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Booking Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach (getCustomerBookings($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>

                                            <td><p class="small"><?=$booking['event_name']?></td>

                                            <td><p class="small"><?=$booking['venue_name']?></p></td>
                                            <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>

                                            <?php if ($status === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'scheduled'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'cancelled'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'unscheduled'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'ongoing'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php elseif ($status === 'ended'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                            <?php endif; ?>

                                            <td>
                                                <?php if ($status === 'pending'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-primary btn-sm editCustomerSchedulebtn" data-id="<?= $request_id ?>" title="Edit Schedule"><i class="bi bi-pen-fill"></i></button>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                    <button class="btn btn-default btn-sm showCancelCustomerBtn" data-id="<?= $request_id  ?> "><i class="bi bi-x-lg" title="Cancel Booking"></i></button>
                                                <?php elseif ($status === 'cancelled'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm showCustomerScheduleBtn" data-id="<?= $request_id  ?> "><i class="bi bi-calendar-check-fill" title="Schedule"></i></button>
                                                    <button class="btn btn-warning btn-sm showCustomerUnscheduleBtn" data-id="<?= $request_id  ?> "><i class="bi bi-calendar-x-fill" title="Unschedule"></i></button>
                                                    <button class="btn btn-primary btn-sm editCustomerSchedulebtn" data-id="<?= $request_id ?>" title="Edit Schedule"><i class="bi bi-pen-fill"></i></button>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                <?php elseif ($status === 'unscheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm showCustomerScheduleBtn" data-id="<?= $request_id  ?> "><i class="bi bi-calendar-check-fill" title="Schedule"></i></button>
                                                    <button class="btn btn-primary btn-sm editCustomerSchedulebtn" data-id="<?= $request_id ?>" title="Edit Schedule"><i class="bi bi-pen-fill"></i></button>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                    <button class="btn btn-default btn-sm showCancelCustomerBtn" data-id="<?= $request_id  ?> "><i class="bi bi-x-lg" title="Cancel Booking"></i></button>
                                                <?php elseif ($status === 'scheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/customerContract.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                    <button class="btn btn-warning btn-sm showCustomerUnscheduleBtn" data-id="<?= $request_id  ?> "><i class="bi bi-calendar-x-fill" title="Unschedule"></i></button>
                                                    <button class="btn btn-primary btn-sm editCustomerSchedulebtn" data-id="<?= $request_id ?>" title="Edit Schedule"><i class="bi bi-pen-fill"></i></button>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                    <button class="btn btn-default btn-sm showCancelCustomerBtn" data-id="<?= $request_id  ?> "><i class="bi bi-x-lg" title="Cancel Booking"></i></button>
                                                <?php elseif ($status === 'ongoing'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/customerContract.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                <?php elseif ($status === 'ended'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/customerContract.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                    <button class="btn btn-danger btn-sm showDeleteBookingBtn" data-id="<?= $request_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                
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
    </section>