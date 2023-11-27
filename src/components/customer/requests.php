<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>My Request</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">My Request</p></li>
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
                        <div class="card-header ">
                            <button class='btn btn-primary btn-sm request'><i class="bi bi-plus-lg"></i> Request</button>
                        </div>

                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th><h6>Organization</h6></th>
                                        <th><h6>Venue</h6></th>
                                        <th><h6>Event Type</h6></th>
                                        <th><h6>Payment Amount</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Time Requested</h6></th>
                                        <th><h6>Action</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerRequestById($pdo) as $approval): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($approval['organization']) ?></p></td>
                                            <td><p class="small"><?= htmlspecialchars($approval['venue_name']) ?></p></td>
                                            <td><p class="small"><?= htmlspecialchars($approval['event_type']) ?></p></td>
                                            <td><p class="small">₱<?= number_format($approval['totalPaymentFee'], 2, '.', ',') ?></p></td>

                                            <?php if ($approval['status'] === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                            <?php elseif ($approval['status'] === 'approved'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                            <?php elseif ($approval['status'] === 'rejected'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                            <?php endif; ?>

                                            <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></p></td>
                                            <td>    
                                            <button class="btn btn-secondary btn-sm customer_details" data-id="<?= $approval['request_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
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