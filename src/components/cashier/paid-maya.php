<!-- Customer Paid Maya Payments Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Paid Maya Payments</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Customer Paid Maya Payments</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Customer Paid Maya Payments Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <!-- Temp removed
                        <form id="filter-form">
                            <div class="row align-items-end">
                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="month" class="control-label">Choose Month</label>
                                        <?php
                                        // Check if month is not set, then set it to the current month
                                        if (!isset($_GET['month'])) {
                                            $currentMonth = date('Y-m');
                                        } else {
                                            $currentMonth = $_GET['month'];
                                        }
                                        ?>
                                        <input type="month" class="form-control form-control-sm rounded-0" name="month" id="month" value="<?= $currentMonth ?>" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <button class="btn btn-sm btn-flat btn-primary"><i class="bi bi-filter"></i> Filter</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        -->
                        <a href="../components/core/admin/excel_reports/Maya_payments.php" title="Maya Payments Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i> Export</a>
                        <!-- Temp removed
                        <a href="../components/core/admin/pdf/maya_paid.php" title="Maya Payments PDF" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                        -->
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Reference No.</h6></th>
                                    <th><h6>Total Amount</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getCustomerMayaPaid($pdo) as $booking): ?>
                                    <tr>
                                        <?php
                                            $booking_id = $booking['booking_id'];
                                            $customer_id = $booking['customer_id'];
                                            $status = $booking['status'];
                                            $paymentStatus = $booking['paymentStatus'];
                                        ?>

                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <td><p class="small"><?=htmlspecialchars($booking['book_ref_number']);?></td>
                                        <td><p class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>

                                        <?php if ($paymentStatus === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'paid'): ?>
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
                                            <?php if ($paymentStatus === 'unpaid'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm showPaidBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-check-lg" title="Paid Booking"></i></button>
                                            <?php elseif ($paymentStatus === 'paid'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/transaction_receipt.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & booking_id= <?= $booking_id ?>" title="Transaction PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($paymentStatus === 'pending'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-success btn-sm GcashConfirmBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-check-lg" title="Confirm Payment"></i></button>
                                                <button class="btn btn-warning btn-sm notifyCustomerBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-x-lg" title="Notify Customer"></i></button>
                                            <?php elseif ($paymentStatus === 'unverified'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-danger btn-sm markFailedBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-x-lg" title="Mark as Failed"></i></button>
                                            <?php elseif ($paymentStatus === 'failed'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-warning btn-sm UndoFailedBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-arrow-counterclockwise" title="Undo"></i></button>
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