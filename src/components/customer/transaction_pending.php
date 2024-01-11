<!-- Requests header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Pending payments</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></p></i></li>
                    <li class="breadcrumb-item active"><p class="small">Pending transactions</p></li>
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
                                        <th><h6>Transaction date</h6></th>
                                        <!-- <th><h6>Venue Fee</h6></th>
                                        <th><h6>Equipment Fee</h6></th> -->
                                        <th><h6>Total amount</h6></th>
                                        <th><h6>Payment method</h6></th>
                                        <!-- <th><h6>Reference Number</h6></th> -->
                                        <th><h6>Payment status</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerPendingPaymentBookings($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= date('M, d Y h:i A', strtotime($booking['transaction_date'])) ?></p></td>

                                            <?php
                                                $booking_id = $booking['booking_id'];
                                                $customer_id = $booking['customer_id'];
                                                $status = $booking['status'];
                                                $paymentStatus = $booking['paymentStatus'];
                                                $paymentType = $booking['paymentType']; $paymentText = htmlspecialchars(($paymentType === 'Cash') ? 'Cash (Walk-in)' : $paymentType);
                                            ?>

                                            <?php foreach (getCustomerRequestById( $pdo, $booking_id)as $request): ?>
                                                <!-- <td><p class="small">₱<?//= htmlspecialchars(number_format($request['venueTotal_fee'], 2, '.', ',')) ?></p></td>
                                                <td><p class="small">₱<?//= htmlspecialchars(number_format($request['totalEquipmentFee'], 2, '.', ',')) ?></p></td> -->
                                            <?php endforeach; ?>
                                            
                                            <td class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></td>
                                            <td><p class="small"><?= $paymentText ?></p></td>
                                            <!-- <td><p class="small"><?//= getReferenceNumber($pdo, $booking_id) ?: 'N/A'; ?></td> -->

                                            <?php if ($paymentStatus === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'unpaid'): ?>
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
                                                <?php if (($paymentStatus === 'pending')&&($paymentType === 'Cash')): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-primary btn-sm changePaymentMethod" data-id="<?= $booking_id ?>" title="Change Payment Method"><i class="bi bi-pen-fill"></i></button>
                                                <?php elseif (($paymentStatus === 'pending')&&($paymentType === 'Paypal')): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-primary btn-sm changePaymentMethod" data-id="<?= $booking_id ?>" title="Change Payment Method"><i class="bi bi-pen-fill"></i></button>
                                                    <a href="paypal_checkout.php?booking_id=<?= $booking_id; ?>" class="btn btn-warning btn-sm"><i class="bi bi-paypal" title="Pay Now With Paypal"></i></a>

                                                <?php elseif ($paymentStatus === 'processing'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php elseif ($paymentStatus === 'unverified'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-primary btn-sm updateReferenceBtn" data-id="<?= $booking_id ?> "><i class="bi bi-pen-fill" title="Update Reference Number"></i></button>
                                                <?php elseif ($paymentStatus === 'failed'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php elseif ($paymentStatus === 'To be followed'): ?>
                                                    <button class="btn btn-secondary btn-sm transaction" data-id="<?= $booking_id ?>" title="Details"><i class="bi bi-search"></i></button>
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