<!--Customer Approval List Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Customer Approval List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Customer Approval List</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Customer Approval List Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="box col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th>Organization</th>
                                    <th>Venue</th>
                                    <th>Status</th>
                                    <th>Request Duration</th>
                                    <th>Time Requested</th>
                                    <th>Time Approved</th>
                                    <th>Time Rejected</th>
                                    <th>Approver</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getCustomerRequests($pdo) as $approval): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($approval['organization']) ?></td>
                                        <td><?= htmlspecialchars($approval['venue_name']) ?></td>
                                        <!-- <td><?= htmlspecialchars($approval['purpose']) ?></td> -->

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php endif; ?>

                                        <td><?= '2 days<?= ' ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></td>

                                        <?php if ($approval['time_approved'] && $approval['time_rejected'] !== null): ?>
                                            <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_approved']))) ?></td>
                                            <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_rejected']))) ?></td>
                                        <?php else: ?>
                                            <td></td>
                                            <td></td>
                                        <?php endif; ?>

                                        <?php    
                                            $approver_id = $approval['approver_id'];   
                                            if ($approver_id === null) {
                                                $approver_name = 'N/A';
                                            } else {
                                                $approver_name = getApproverName($pdo, $approver_id);
                                            }
                                        ?>

                                        <td><?= htmlspecialchars($approver_name) ?></td>
                                        <td>    
                                            <button class="btn btn-secondary btn-sm customer_details" data-id="<?= $approval['organization'] ?>"><i class="bi bi-search"></i> Details</button>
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