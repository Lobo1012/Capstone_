<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Payment Received Reports</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Reports</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Bookings content -->
<section class="content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <?php 
                            $date_from = !empty($_GET['date_from']) ? $_GET['date_from'] : '';
                            $date_to = !empty($_GET['date_to']) ? $_GET['date_to'] : '';
                            $selectedPaymentMethod = !empty($_GET['paymentMethod']) ? $_GET['paymentMethod'] : '';
                        ?>
                        <form action="" id="filter-form">
                            <h4>Date Range </h4>
                            <div class="d-flex justify-content-between  mb-2">
                            <?php if (empty($date_from) || empty($date_to)) { ?>
                                <span class="text-muted">(All Dates)</span>
                            <?php } else { ?>
                                <span class="text-muted">From <?php echo date('M d Y', strtotime($date_from)); ?>
                                to <?php echo date('M d Y', strtotime($date_to)); ?></span>
                            <?php } ?>

                            <span class="text-muted">Payment Method: <?php echo !empty($selectedPaymentMethod) ? ucfirst($selectedPaymentMethod) : 'All'; ?></span>
                            </div>
                            <div class="row align-items-end">
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date-from" class="control-label">From</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date_from" id="date-from" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date-to" class="control-label">Until</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date_to" id="date-to" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="paymentMethod" class="control-label">Payment Method</label>
                                        <select class="form-control form-control-sm rounded-0" name="paymentMethod" id="paymentMethod" >
                                            <option value="">Select Payment Method</option>
                                            <option value="paypal">Paypal</option>
                                            <option value="maya">Maya</option>
                                            <option value="cash">Cash (Walk-in)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <button class="btn btn-sm btn-flat btn-primary"><i class="bi bi-filter"></i> Filter</button>
                                </div>
                                </div>
                            </div>
                        </form>
                        <a href="../components/core/admin/pdf/payment_received_report.php?date_from=<?= urlencode($date_from); ?>&date_to=<?= urlencode($date_to); ?>&paymentMethod=<?= urlencode($selectedPaymentMethod); ?>" title="Maya Payments PDF" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Export PDF</a>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Ref. Number</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Amount Paid</h6></th>
                                    <th><h6>Paid Via</h6></th>
                                    <th><h6>Date Paid</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getAllFilteredCustomerPayments($pdo,$date_from,$date_to,$selectedPaymentMethod) as $booking): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($booking['book_ref_number']) ?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>
                                        <?php $status = $booking['status'];?>

                                        <td><p class="small"><?=$booking['event_name']?></p></td>
                                        
                                        <td><p class="small">&#8369;<?= number_format($booking['totalPaymentFee'], 2, '.', ',') ?></p></td>

                                        
                                        <td><p class="small"><?=$booking['paymentType']?></p></td>
                                        <td>
                                                <p class="small">
                                                    <?php
                                                        $payment_date = strtotime($booking['payment_date']);

                                                        echo date('M d, Y', $payment_date);

                                                    ?>
                                                </p>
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

<script>
        const dateFromInput = document.getElementById('date-from');
    const dateToInput = document.getElementById('date-to');

    dateFromInput.addEventListener('change', () => {
    const dateFrom = new Date(dateFromInput.value);
    const dateTo = new Date(dateToInput.value);

    if (dateFrom > dateTo) {
        // Display an error message
        alert('Date From cannot be greater than Date To.');
        dateFromInput.value = ''; // Clear the invalid value
    }
    });

    dateToInput.addEventListener('change', () => {
    const dateFrom = new Date(dateFromInput.value);
    const dateTo = new Date(dateToInput.value);

    if (dateTo < dateFrom) {
        // Display an error message
        alert('Date To cannot be earlier than Date From.');
        dateToInput.value = ''; // Clear the invalid value
    }
    });
</script>
