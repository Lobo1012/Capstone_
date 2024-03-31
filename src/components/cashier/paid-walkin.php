<!-- Customer Paid Walk-in Payments Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Paid Walk-in Payments</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Customer Paid Walk-in Payments</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Customer Paid Walk-in Payments Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <a href="../components/core/admin/excel_reports/walkin_payments.php" title="Walk-in Payments Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i> Export</a>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Reference No.</h6></th>
                                    <th><h6>Total Amount</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Payment Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getCustomerWalkinPaid($pdo) as $booking): ?>
                                    <tr>
                                        <?php
                                            $booking_id = $booking['booking_id'];
                                            $customer_id = $booking['customer_id'];
                                            $status = $booking['status'];
                                        ?>
                                        
                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <?php $paymentStatus = $booking['paymentStatus'];?>
                                        <td><p class="small"><?=$booking['book_ref_number']?></td>
                                        <td><p class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>

                                        <?php if ($paymentStatus === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'paid'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'unpaid'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'processing'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php endif; ?>

                                        <td>
                                            <?php if ($paymentStatus === 'pending'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm showPaidBtn" data-id="<?= $booking_id  ?> "><i class="bi bi-check-lg" title="Confirm Payment"></i></button>
                                            <?php elseif ($paymentStatus === 'paid'): ?>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/transaction_receipt.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & booking_id= <?= $booking_id ?>" title="Transaction PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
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