<!-- Approval Requests Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Approval Requests</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Request List</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Approval Requests Content -->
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
                                    <th>Purpose</th>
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
                                <?php foreach (displayApprovalRequest($pdo) as $approvalRequest): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($approvalRequest['organization']) ?></td>
                                        <td><?= htmlspecialchars($approvalRequest['venue_name']) ?></td>
                                        <td><?= htmlspecialchars($approvalRequest['purpose']) ?></td>

                                        <?php if ($approvalRequest['status'] === 'pending'): ?>
                                            <td><span class="badge badge-warning"><?= htmlspecialchars($approvalRequest['status']) ?></span></td>
                                        <?php elseif ($approvalRequest['status'] === 'approved'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars($approvalRequest['status']) ?></span></td>
                                        <?php elseif ($approvalRequest['status'] === 'rejected'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars($approvalRequest['status']) ?></span></td>
                                        <?php endif; ?>

                                        <td><?= $_SESSION['approver'] = '2 days' ?></td>
                                        <td><?= date('m/d/Y g:i A', strtotime($approvalRequest['time_requested'])) ?></td>

                                        <?php if ($approvalRequest['time_approved'] && $approvalRequest['time_rejected'] !== null): ?>
                                            <td><?= date('m/d/Y g:i A', strtotime($approvalRequest['time_approved'])) ?></td>
                                            <td><?= date('m/d/Y g:i A', strtotime($approvalRequest['time_rejected'])) ?></td>
                                        <?php else: ?>
                                            <td></td>
                                            <td></td>
                                        <?php endif; ?>

                                        <td><?= $_SESSION['approver'] = 'Allester Cortz' ?></td>

                                        <td>
                                            <div class="d-inline-flex">
                                                <form action="../components/core/admin/approval/approval_approve.php" method="post">
                                                    <input type="hidden" name="approve_id" value="<?= $approvalRequest['id'] ?>">
                                                    <button type="submit" class='btn btn-success btn-sm approve mx-1' title="Approve">
                                                        <i class="bi bi-hand-thumbs-up-fill"></i>
                                                    </button>
                                                </form>
                                                <form action="hello.php" method="post">
                                                    <input type="hidden" name="dissapprove_id" value="<?= $approvalRequest['id'] ?>">
                                                    <button type="submit" class='btn btn-danger btn-sm approve mx-1' title="Dissapprove">
                                                        <i class="bi bi-hand-thumbs-down-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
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