<!-- Department Pending Requests Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department Pending Requests</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Department Pending Request List</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Department Pending Requests Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="box col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Request ID</h6></th>
                                    <th><h6>Department ID</h6></th>
                                    <th><h6>Organization</h6></th>
                                    <th><h6>Venue</h6></th>
                                    <th><h6>Purpose</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Time Requested</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getDepartmentPendingRequests($pdo) as $approval): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($approval['request_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['department_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['organization']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['venue_name']) ?></p></td>

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php endif; ?>
                                        
                                        <?php    
                                            $department_id = $approval['department_id'];   
                                            if ($department_id === null) {
                                                $department_name = 'N/A';
                                            } else {
                                                $department_name = getDepartmentName($pdo, $department_id);
                                            }
                                        ?>

                                        <td><p class="small"><?= htmlspecialchars($department_name) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></p></td>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm department_details" data-id="<?= $approval['request_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button  class="btn btn-primary btn-sm approve DepartmentApproveBtn" data-id="<?= $approval['request_id'] ?>" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                                            <button  class="btn btn-danger btn-sm approve DepartmentDisapproveBtn" data-id="<?= $approval['request_id'] ?>" title="Disapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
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