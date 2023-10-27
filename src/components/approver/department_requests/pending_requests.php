<!-- Department Pending Requests Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Department Pending Requests</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Department Pending Request List</li>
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
                                    <th>ID</th>
                                    <th>Organization</th>
                                    <th>Venue</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                    <th>Time Requested</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getDepartmentPendingRequests($pdo) as $approval): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($approval['request_id']) ?></td>
                                        <td><?= htmlspecialchars($approval['organization']) ?></td>
                                        <td><?= htmlspecialchars($approval['venue_name']) ?></td>

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></td>
                                        <?php endif; ?>
                                        
                                        <?php    
                                            $department_id = $approval['department_id'];   
                                            if ($department_id === null) {
                                                $department_name = 'N/A';
                                            } else {
                                                $department_name = getDepartmentName($pdo, $department_id);
                                            }
                                        ?>

                                        <td><?= htmlspecialchars($department_name) ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></td>
                                        
                                        <td>
                                            <button class="btn btn-secondary btn-sm department_details" data-id="<?= $approval['request_id'] ?>"><i class="bi bi-search"></i> Details</button>
                                            <button  class="btn btn-success btn-sm approve mx-1 approveBtn" data-id="<?= $approval['request_id'] ?>" ><i class="bi bi-hand-thumbs-up-fill"></i>Approve</button>
                                            <button  class="btn btn-danger btn-sm approve mx-1 disapproveBtn" data-id="<?= $approval['request_id'] ?>" ><i class="bi bi-hand-thumbs-down-fill"></i>Reject</button>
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