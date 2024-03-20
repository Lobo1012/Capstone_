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
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <?php 
                            $date_from = !empty($_GET['date_from']) ? $_GET['date_from'] : '';
                            $date_to = !empty($_GET['date_to']) ? $_GET['date_to'] : '';
                            $selectedStatus = !empty($_GET['status']) ? $_GET['status'] : '';
                        ?>
                        <form id="filter-form">
                        <h5>Date Range</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <?php if (empty($date_from) || empty($date_to)) { ?>
                                    <h6 class="text-muted">All Dates</h6>
                                    <?php } else { ?>
                                    <h6 class="text-muted">From 
                                        <span class="text-primary"><?php echo date('M d Y', strtotime($date_from)); ?></span> to
                                        <span class="text-primary"><?php echo date('M d Y', strtotime($date_to)); ?></span>
                                    </h6>
                                <?php } ?>

                                <h6 class="text-muted">Booking Status: 
                                    <span class="text-primary"><?php echo !empty($selectedStatus) ? ucfirst($selectedStatus) : 'All'; ?></span>
                                </h6>    
                            </div>
                            
                            <div class="row align-items-end">
                                <div class="col-lg-2">
                                    <div class="mb-2">
                                    <label for="date_from" class="h6">From</label>
                                        <input type="date" class="form-control" name="date_from" id="date_from" required="required">
                                    </div>
                                </div>

                                <div class="col-lg-2">
                                    <div class="mb-2">
                                    <label for="date_to" class="h6">Until</label>
                                        <input type="date" class="form-control" name="date_to" id="date_to" required="required">
                                    </div>
                                </div>

                                <div class="col-lg-2">
                                    <div class="mb-2">
                                        <label for="status" class="h6">Booking Status</label>
                                        <select class="form-control" style="width: 100%;" name="status" id="status" >
                                            <option value="">Select Status</option>
                                            <option value="ongoing">Ongoing</option>
                                            <option value="scheduled">Scheduled</option>
                                            <option value="ended">Ended</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2">
                                    <div class="mt-2 mb-2">
                                        <button class="btn btn-primary btn-sm-block"><i class="bi bi-filter"></i> Filter</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <a href="../components/core/admin/pdf/department_bookings.php?date_from=<?= urlencode($date_from); ?>&date_to=<?= urlencode($date_to); ?>&status=<?= urlencode($selectedStatus); ?>" title="Maya Payments PDF" class="btn btn-default btn-sm mt-2"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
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
