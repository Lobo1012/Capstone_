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
        <div class="row">
            

            <!-- Paid Bookings -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success shadow">
                    <div class="inner">
                        <h3><?=getTotalpaid($pdo)?></h3>
                        <p class="small">Paid Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <a href="#paid" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning shadow">
                    <div class="inner">
                        <h3><?=getTotalMayaPayment($pdo)?></h3>
                        <p class="small">Maya Payments</p>
                    </div>
                    <div class="icon">
                        <i class="nav-icon bi bi-wallet2"></i>
                    </div>
                    <a href="../cashier/maya.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            
            <!-- PayPal Payments -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-primary shadow">
                    <div class="inner">
                        <h3><?=getTotalPaypalPayment($pdo)?></h3>
                        <p class="small">Paypal Payments</p>
                    </div>
                    <div class="icon">  
                        <i class="bi bi-paypal"></i>
                    </div>
                    <a href="../cashier/paypal.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- Walk-In Payments -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger shadow">
                    <div class="inner">
                        <h3><?=getTotalWalkinPayment($pdo)?></h3>
                        <p class="small">Walk-In Payments</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-person-walking"></i>
                    </div>
                    <a href="../cashier/paid-walkin.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- ApexChart Js Total Profit Per Month -->
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-body">
                            <form id="filter-form">
                                <div class="row align-items-end">
                                    <div class="col-lg-2">
                                        <div class="mb-2">
                                        <?php
                                            // Get the current year
                                            $currentYear = date('Y');
                                            ?>
                                            <label for="year" class="text-muted h6">Choose Year: 
                                                <span class="text-primary"><?php echo !empty($_GET['year']) ? ucfirst($_GET['year']) : $currentYear; ?></span>
                                            </label>
                                            
                                            <select class="form-control" name="year" id="year" required="required">
                                                <?php
                                                // Loop through years from 2020 to the current year
                                                for ($year = 2020; $year <= $currentYear; $year++) {
                                                    // Set the selected attribute for the current year
                                                    $selected = ($year == $currentYear) ? 'selected' : '';
                                                    echo "<option value=\"$year\" $selected>$year</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-2">
                                            <button class="btn btn-sm-block btn-primary"><i class="bi bi-filter"></i> Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        <div class="position-relative mt-4 mb-4">
                            <div id="profit"></div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</section>

<!-- Customer Paid Bookings -->
<section class="content-header" id="paid">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Paid Bookings</h3>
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
                        <a href="../components/core/admin/excel_reports/paid_bookings.php" title="Paid Bookings Csv" class="btn btn-default btn-sm"><i class="bi bi-filetype-xlsx"></i> Export</a>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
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
                                        <?php
                                            $booking_id = $booking['booking_id'];
                                            $customer_id = $booking['customer_id'];
                                            $status = $booking['status'];
                                            $paymentStatus = $booking['paymentStatus'];
                                        ?>

                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <td><p class="small"><?=$booking['event_name']?></td>
                                        <td><p class="small">₱<?= htmlspecialchars(number_format($booking['totalPaymentFee'], 2, '.', ',')) ?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>

                                        <?php if ($paymentStatus === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'paid'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'unpaid'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'processing'): ?>
                                            <td><p class="small"><span class="badge badge-primary"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php elseif ($paymentStatus === 'failed'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($paymentStatus)) ?></span></p></td>
                                        <?php endif; ?>

                                        <td>
                                            <button class="btn btn-secondary btn-sm showBookingDetails" data-id="<?= $booking_id  ?>" title="Details"><i class="bi bi-search"></i></button>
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