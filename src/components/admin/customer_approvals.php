<!--Customer Approval List Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customer Approval List</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Customer Approval List</p></li>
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
                                    <th><h6>Organization</h6></th>
                                    <th><h6>Venue</h6></th>
                                    <th><h6>Approver</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getCustomerRequests($pdo) as $approval): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($approval['organization']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['venue_name']) ?></p></td>
                                        <?php    
                                            $approver_id = $approval['approver_id'];   
                                            if ($approver_id === null) {
                                                $approver_name = 'N/A';
                                            } else {
                                                $approver_name = getApproverName($pdo, $approver_id);
                                            }
                                        ?>

                                        <td><p class="small"><?= htmlspecialchars($approver_name) ?></p></td>
                                        <!-- <td><p class="small"><?= htmlspecialchars($approval['purpose']) ?></p></td> -->

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php endif; ?>

                                        <!-- <td><p class="small"><?= '2 days<?= ' ?></p></td> -->
                                        <!-- <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></p></td> -->

                                        <?php if ($approval['time_approved'] && $approval['time_rejected'] !== null): ?>
                                            <!-- <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_approved']))) ?></p></td> -->
                                            <!-- <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_rejected']))) ?></p></td> -->
                                        <?php else: ?>
                                            <!-- <td></td> -->
                                            <!-- <td></td> -->
                                        <?php endif; ?>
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
</section>