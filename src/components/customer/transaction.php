<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>My Transactions</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></p></i></li>
                    <li class="breadcrumb-item active"><p class="small">My Transactions</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>
    
<!-- Requests content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">                        
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th><h6>Transaction Date</h6></th>
                                        <!-- <th><h6>Venue Fee</h6></th>
                                        <th><h6>Equipment Fee</h6></th> -->
                                        <th><h6>Total Amount</h6></th>
                                        <th><h6>Payment Method</h6></th>
                                        <th><h6>Reference Number</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerTransactionById($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= date('M, d Y h:i A', strtotime($booking['transaction_date'])) ?></p></td>

                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>
                                            <?php $status = $booking['status'];?>
                                            <?php $paymentStatus = $booking['paymentStatus'];?>
                                            <?php $paymentType = $booking['paymentType']; $paymentText = htmlspecialchars(($paymentType === 'Cash') ? 'Cash (Walk-in)' : $paymentType); ?>

                                            <?php foreach (getCustomerRequestById( $pdo, $request_id)as $request): ?>
                                                <!-- <td><p class="small">₱<?//= htmlspecialchars(number_format($request['venueTotal_fee'], 2, '.', ',')) ?></p></td>
                                                <td><p class="small">₱<?//= htmlspecialchars(number_format($request['totalEquipmentFee'], 2, '.', ',')) ?></p></td> -->
                                            <?php endforeach; ?>
                                            <td class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></td>
                                            <td><p class="small"><?= $paymentText ?></p></td>
                                            <td><p class="small"><?= getReferenceNumber($pdo, $booking_id) ?: 'N/A'; ?></td>
                                            <?php if ($paymentStatus === 'Partially Paid'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Unpaid'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus  === 'processing'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus )) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'unverified'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'failed'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'To be followed'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php endif; ?>       
                                            <td>
                                                <?php if ($paymentStatus === 'Unpaid'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-danger btn-sm" href="../components/core/admin/pdf/payment_slip.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Payment Slip PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($paymentStatus === 'Paid'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/transaction_receipt.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Transaction PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($paymentStatus === 'processing'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php elseif ($paymentStatus === 'unverified'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-primary btn-sm updateReferenceBtn" data-id="<?= $request_id ?> "><i class="bi bi-pen-fill" title="Update Reference Number"></i></button>
                                                <?php elseif ($paymentStatus === 'failed'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php elseif ($paymentStatus === 'To be followed'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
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