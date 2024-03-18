<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department Booking Reports</h3>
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
                                    $selectedStatus = !empty($_GET['status']) ? $_GET['status'] : '';
                                ?>
                        <form action="" id="filter-form">
                            <h4>Date Range</h4>
                            <div class="d-flex justify-content-between  mb-2">
                            <?php if (empty($date_from) || empty($date_to)) { ?>
                                <span class="text-muted">(All Dates)</span>
                            <?php } else { ?>
                                <span class="text-muted">From <?php echo date('M d Y', strtotime($date_from)); ?>
                                to <?php echo date('M d Y', strtotime($date_to)); ?></span>
                            <?php } ?>

                            <span class="text-muted">Booking Status: <?php echo !empty($selectedStatus) ? ucfirst($selectedStatus) : 'All'; ?></span>
                            </div>
                            <div class="row align-items-end">
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date_from" class="control-label">From</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date_from" id="date_from" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="date_to" class="control-label">Until</label>
                                        <input type="date" class="form-control form-control-sm rounded-0" name="date_to" id="date_to" required="required">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="status" class="control-label">Booking Status</label>
                                        <select class="form-control form-control-sm rounded-0" name="status" id="status" >
                                            <option value="">Select Status</option>
                                            <option value="ongoing">Ongoing</option>
                                            <option value="scheduled">Scheduled</option>
                                            <option value="ended">Ended</option>
                                            <option value="cancelled">Cancelled</option>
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
                        <a href="../components/core/admin/pdf/customer_bookings.php?date_from=<?= urlencode($date_from); ?>&date_to=<?= urlencode($date_to); ?>&paymentMethod=<?= urlencode($selectedPaymentMethod); ?>" title="Maya Payments PDF" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Export PDF</a>
                    
                    </div>
                    </div>

                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Ref. Number</h6></th>
                                    <th><h6>Booked By</h6></th>
                                    <th><h6>Event Name</h6></th>
                                    <th><h6>Event Date</h6></th>
                                    <th><h6>Venue</h6></th>
                                    <th><h6>Status</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $date_from = !empty($_GET['date_from']) ? $_GET['date_from'] : '';
                                    $date_to = !empty($_GET['date_to']) ? $_GET['date_to'] : '';
                                    $selectedStatus = !empty($_GET['status']) ? $_GET['status'] : '';
                                ?>
                                <?php foreach (getAllFilteredDepartmentBookings($pdo,$date_from,$date_to,$selectedStatus) as $booking): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                        <td><p class="small"><?=$booking['first_name']?> <?=$booking['last_name']?></p></td>
                                        <?php $status = $booking['status'];?>

                                        <td><p class="small"><?=$booking['event_name']?></p></td>
                                        <td>
                                                <p class="small">
                                                    <?php
                                                        $start_date = strtotime($booking['start_date']);
                                                        $end_date = strtotime($booking['end_date']);

                                                        echo date('M d', $start_date);

                                                        if ($start_date === $end_date) {
                                                            // If start date and end date are the same
                                                            echo ', ' . date('Y', $start_date);
                                                        } elseif (date('M Y', $start_date) === date('M Y', $end_date)) {
                                                            // If start date and end date are in the same month
                                                            echo ' - ' . date('d, Y', $end_date);
                                                        } else {
                                                            // If start date and end date are in different months
                                                            echo ' - ' . date('M d, Y', $end_date);
                                                        }
                                                    ?>
                                                </p>
                                            </td>
                                        <td><p class="small"><?=$booking['venue_name']?></p></td>

                                        <?php if ($status === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php elseif ($status === 'scheduled'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php elseif ($status === 'cancelled'): ?>
                                            <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php elseif ($status === 'unscheduled'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php elseif ($status === 'ongoing'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php elseif ($status === 'ended'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status)) ?></span></p></td>
                                        <?php endif; ?>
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
