<!-- Booking header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>My Bookings</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">My Bookings</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Booking content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header ">
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i> Book</button>
                        </div>
                        <div class="card-body">
                        <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th class="h6">ID</th>
                                        <th class="h6">Venue</th>
                                        <th class="h6">Event Duration</th>
                                        <th class="h6">Venue Total Fee</th>
                                        <th class="h6">Equipments Fee</th>
                                        <th class="h6">Total Payment</th>
                                        <th class="h6">Booking Status</th>
                                        <th class="h6">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerBookingById($pdo) as $booking): ?>
                                        <tr>
                                            <td class="small"><?= htmlspecialchars($booking['booking_id']) ?></td>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>

                                            <?php foreach (getCustomerRequestById( $pdo, $request_id)as $request): ?>
                                                <td class="small"><?= htmlspecialchars($request['venue_name']) ?></td>
                                                <td class="small"><?= htmlspecialchars($request['event_duration']) ?> hour's</td>
                                                <td class="small">₱<?= htmlspecialchars(number_format($request['venueTotal_fee'], 2, '.', ',')) ?></td>
                                                <td class="small">₱<?= htmlspecialchars(number_format($request['totalEquipmentFee'], 2, '.', ',')) ?></td>
                                            <?php endforeach; ?>
                                            
                                            <td class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></td>
                                            <?php if ($status  === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'scheduled'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'unscheduled'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php endif; ?>        
                                            <td>
                                                <?php if ($status === 'pending'): ?>
                                                    <button class="btn btn-secondary btn-sm customerBook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm booking-pay" data-id="<?= $request_id ?>" title="Proceed Payment"><i class="bi bi-credit-card-fill"></i></button>
                                                <?php elseif ($status === 'unscheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm customerBook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-danger btn-sm" href="../components/core/admin/pdf/payment_slip.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Payment Slip PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                    <?php elseif ($status === 'scheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm customerBook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-danger text-success btn-sm" href="../components/core/admin/pdf/permit.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Permit PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                    <a class="btn btn-danger text-warning btn-sm" href="../components/core/admin/pdf/customer_contract.php?customer_id=<?= $customer_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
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