<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer GCash Payments</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">GCash Payments</p></li>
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
                        <a href="../components/core/admin/excel_reports/gcash_payments.php" title="GCash Payments Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i> Export</a>
                    </div>
                    <div class="card-body">
                    <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Reference No.</h6></th>
                                    <!-- <th><h6>Screenshot</h6></th> -->
                                    <th><h6>Total Amount</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach (getCustomerGCashPayments($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>
                                            <?php $paymentStatus = $booking['paymentStatus'];?>
                                            <td><p class="small"><?=$booking['event_name']?></td>
                                            <td><p class="small"><?=getReferenceNumber($pdo, $booking_id );?></td>

                                            <!-- <td>
                                            <?php// $screenshotData = getGPaymentScreenshot($pdo, $booking_id); ?>
                                            <?php// if ($screenshotData): ?>
                                                <img src="../../src/uploads/g-screenshot/<?//= $screenshotData ?>" alt="Payment Screenshot" width="25" height="25">
                                            <?php// else: ?>
                                                <p class="text-muted">No screenshot available</p>
                                            <?php// endif; ?>
                                            </td> -->

                                            <td><p class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></p></td>
                                            <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>
                                            <?php if ($paymentStatus === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Unpaid'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'processing'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'unverified'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'failed'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php endif; ?>

                                            <td>
                                                <?php if ($paymentStatus === 'Unpaid'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm showPaidBtn" data-id="<?= $request_id  ?> "><i class="bi bi-receipt" title="Paid Booking"></i></button>
                                                <?php elseif ($paymentStatus === 'Paid'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-warning btn-sm UndoPaidBtn" data-id="<?= $request_id  ?> "><i class="bi bi-arrow-counterclockwise" title="Undo"></i></button>
                                                <?php elseif ($paymentStatus === 'processing'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm GcashConfirmBtn" data-id="<?= $request_id  ?> "><i class="bi bi-check-lg" title="Confirm Payment"></i></button>
                                                    <button class="btn btn-warning btn-sm notifyCustomerBtn" data-id="<?= $request_id  ?> "><i class="bi bi-x-lg" title="Unverify Payment"></i></button>
                                                <?php elseif ($paymentStatus === 'unverified'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-danger btn-sm markFailedBtn" data-id="<?= $request_id  ?> "><i class="bi bi-x-lg" title="Mark as Failed"></i></button>
                                                <?php elseif ($paymentStatus === 'failed'): ?>
                                                    <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-warning btn-sm UndoFailedBtn" data-id="<?= $request_id  ?> "><i class="bi bi-arrow-counterclockwise" title="Undo"></i></button>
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

    