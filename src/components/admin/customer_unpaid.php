<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Unpaid Bookings</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Unpaid Bookings</p></li>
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
                        <a href="" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Total Amount</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach (getCustomerUnpaidBookings($pdo) as $booking): ?>
                                        <tr>
                                            <td class="small"><?= htmlspecialchars($booking['booking_id']) ?></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>

                                            <td class="small"><?=$booking['event_name']?></td>
                                            <td class="small"><?=$booking['venue_name']?></td>

                                            <td class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></td>
                                            <td class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></td>
                                            
                                            <?php if ($booking['paymentStatus'] === 'Partially Paid'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php elseif ($booking['paymentStatus'] === 'Paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php elseif ($booking['paymentStatus'] === 'Unpaid'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($booking['paymentStatus'])) ?></span></p></td>
                                            <?php endif; ?>
                                            <td>
                                                <button class="btn btn-secondary btn-sm viewUnpaidbtn" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-success btn-sm mark-as-paid" data-id="<?= $request_id  ?> "><i class="bi bi-receipt"></i> Mark as Paid</button>
                                            </td>
                                        </tr>s
                                    <?php endforeach; ?>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>