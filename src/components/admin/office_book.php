<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Office Scheduled Bookings</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Office Scheduled Bookings</p></li>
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
                        <a href="../components/core/admin/excel_reports/office_bookings.php" class="btn btn-default btn-sm"><i class="bi bi-filetype-csv"></i> Export</a>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Office</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getAllOfficeScheduledBookings($pdo) as $booking): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <?php $booking_id = $booking['booking_id'];?>
                                        <?php $office_id = $booking['office_id'];?>
                                        <?php $status = $booking['status'];?>

                                        <td><p class="small"><?=$booking['event_name']?></p></td>

                                        <td><p class="small"><?=$booking['venue_name']?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>
                                        <td><p class="small"><?=$booking['office_name']?></p></td>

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
                                            <?php if ($status === 'scheduled'): ?>
                                                <button class="btn btn-secondary btn-sm showOfficeBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm editOfficeSchedulebtn" data-id="<?= $booking_id ?>" title="Edit schedule"><i class="bi bi-pen-fill"></i></button>
                                                <button class="btn btn-default btn-sm showCancelOfficeBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-x-lg" title="Cancel booking"></i></button>
                                            <?php elseif ($status === 'ongoing'): ?>
                                                <button class="btn btn-secondary btn-sm showOfficeBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/officeContract.php?office_id=<?= $office_id?> & booking_id= <?= $booking_id ?> & booking_id= <?= $booking_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <button class="btn btn-danger btn-sm showDelOfficeBookingBtn" data-id="<?= $booking_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                            <?php elseif ($status === 'ended'): ?>
                                                <button class="btn btn-secondary btn-sm showOfficeBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/officeContract.php?office_id=<?= $office_id?> & booking_id= <?= $booking_id ?> & booking_id= <?= $booking_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <button class="btn btn-danger btn-sm showDelOfficeBookingBtn" data-id="<?= $booking_id  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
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