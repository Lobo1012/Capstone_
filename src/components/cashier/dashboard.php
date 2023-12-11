<!-- Dashboard cards header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Dashboard</h3>
            </div>
            
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../cashier/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Dashboards</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard cards content -->
<section class="content">
    <div class="container-fluid">
        <!-- Events -->
        <div class="row">
            <!-- Schedules -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success shadow">
                    <div class="inner">
                        <h3><?=getTotalpaid($pdo)?></h3>
                        <p class="small">Paid Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <a href="#paid" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning shadow">
                    <div class="inner">
                        <h3><?=getTotalpendingPayment($pdo)?></h3>
                        <p class="small">Pending Payments</p>
                    </div>
                    <div class="icon">
                        <i class="nav-icon bi bi-hourglass-split"></i>
                    </div>
                    <a href="../cashier/pending.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- User accounts -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-primary shadow">
                    <div class="inner">
                        <h3><?=getTotalGCashPayment($pdo)?></h3>
                        <p class="small">GCash Payments</p>
                    </div>
                    <div class="icon">  
                        <i class="bi bi-credit-card-2-front-fill"></i>
                    </div>
                    <a href="../cashier/gcash.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- Approved -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger shadow">
                    <div class="inner">
                        <h3><?=getTotalWalkinPayment($pdo)?></h3>
                        <p class="small">Walk-in Payments</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-cash"></i>
                    </div>
                    <a href="../cashier/walk-in.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- ApexChart Js Total Profit Per month-->
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <div class="position-relative mb-4">
                            <div id="profit"></div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</section>
<!-- Bookings header -->
<section class="content-header" id="paid">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Paid Bookings</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../cashier/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Paid Bookings</p></li>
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
                        <a href="../components/core/cashier/excel_reports/customer_bookings.php" title="Customer Bookings Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i></a>
                    </div>
                    <div class="card-body">
                    <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Total Amount</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Payment Status</h6></th>
                                    <th><h6>Action</h6></th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach (getCustomerPaidPayments($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                            <?php $booking_id = $booking['booking_id'];?>
                                            <?php $customer_id = $booking['customer_id'];?>
                                            <?php $request_id = $booking['customerRequest_id'];?>
                                            <?php $status = $booking['status'];?>
                                            <?php $paymentStatus = $booking['paymentStatus'];?>

                                            <td><p class="small"><?=$booking['event_name']?></td>

                                            <td><p class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></p></td>
                                            <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>
                                            <?php if ($paymentStatus === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Paid'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'Unpaid'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php elseif ($paymentStatus === 'processing'): ?>
                                                <td><p class="small"><span class="badge badge-primary"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                            <?php endif; ?>
                                            <td>
                                                <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $request_id  ?>" title="Details"><i class="bi bi-search"></i></button>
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

    
