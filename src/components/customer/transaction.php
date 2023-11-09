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
                                        <th><h6>Venue Total</h6></th>
                                        <th><h6>Equipment Total</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Total Amount</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerTransactionById($pdo) as $booking): ?>
                                        <tr>
                                            <td class="small"><?= htmlspecialchars($booking['transaction_date']) ?></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>

                                            <?php foreach (getCustomerRequestById( $pdo, $request_id)as $request): ?>
                                                <td class="small">₱<?= htmlspecialchars(number_format($request['venueTotal_fee'], 2, '.', ',')) ?></td>
                                                <td class="small">₱<?= htmlspecialchars(number_format($request['totalEquipmentFee'], 2, '.', ',')) ?></td>
                                            <?php endforeach; ?>
                                            
                                            <?php if ($booking['paymentStatus'] === 'Partially Paid'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php elseif ($booking['paymentStatus'] === 'Paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php elseif ($booking['paymentStatus'] === 'Unpaid'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php endif; ?>
                                            
                                            <td class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></td>
                                            <td>
                                                <button class="btn btn-secondary btn-sm transaction" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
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