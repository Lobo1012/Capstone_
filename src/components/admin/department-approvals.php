<!--Department Approval List Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Department Approval List</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Department Approval List</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Department Approval List Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="box col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header">
                        <a href="../components/core/admin/excel_reports/department_requests.php" class="btn btn-default btn-sm"><i class="bi bi-filetype-csv"></i> Export</a>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>ID</h6></th>
                                    <th><h6>Organization</h6></th>
                                    <th><h6>Venue</h6></th>
                                    <th><h6>Approver</h6></th>
                                    <th><h6>Status</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (getDepartmentRequests($pdo) as $approval): ?>
                                    <tr>
                                        <td><p class="small"><?= htmlspecialchars($approval['request_id']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['organization']) ?></p></td>
                                        <td><p class="small"><?= htmlspecialchars($approval['venue_name']) ?></p></td>
                                        
                                        <?php    
                                            $approver = $approval['approver'];  
                                            
                                            if ($approver === null) {
                                                $approver_name = 'N/A';
                                            } else {
                                                $approver_name = $approval['approver'];
                                            }
                                        ?>

                                        <td><p class="small"><?= htmlspecialchars($approver_name) ?></p></td>

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approval['status'])) ?></span></p></td>
                                        <?php endif; ?>

                                        <td>
                                                <?php if ($approval['status'] === 'pending'): ?>
                                                    <button class="btn btn-secondary btn-sm department_details" data-id="<?= $approval['request_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm approve DepartmentApproveBtn" data-id="<?= $approval['request_id'] ?>" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                                            <button class="btn btn-danger btn-sm approve DepartmentDisapproveBtn" data-id="<?= $approval['request_id'] ?>" title="Disapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
                                                <?php elseif ($approval['status'] === 'rejected'): ?>
                                                    <button class="btn btn-secondary btn-sm department_details" data-id="<?= $approval['request_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-danger btn-sm showDeleteDeptRequestBtn" data-id="<?= $approval['request_id']  ?>" title="Delete"><i class="bi bi-trash-fill"></i></button>
                                                <?php elseif ($approval['status'] === 'approved'): ?>
                                                    <button class="btn btn-secondary btn-sm department_details" data-id="<?= $approval['request_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <?php endif; ?>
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