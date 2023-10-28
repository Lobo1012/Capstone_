<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Request</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">My Request</li>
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
                                        <th>Organization</th>
                                        <th>Venue</th>
                                        <th>Event Type</th>
                                        <th>Payment Amount</th>
                                        <th>Status</th>
                                        <th>Time Requested</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerRequestById($pdo) as $approval): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($approval['organization']) ?></td>
                                            <td><?= htmlspecialchars($approval['venue_name']) ?></td>
                                            <td><?= htmlspecialchars($approval['event_type']) ?></td>
                                            <td>₱<?= htmlspecialchars($approval['venueTotal_fee']) ?></td>

                                            <?php if ($approval['status'] === 'pending'): ?>
                                                <td><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                            <?php elseif ($approval['status'] === 'approved'): ?>
                                                <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                            <?php elseif ($approval['status'] === 'rejected'): ?>
                                                <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                            <?php endif; ?>

                                            <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></td>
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