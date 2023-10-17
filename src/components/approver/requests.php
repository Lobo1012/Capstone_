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
                                    <th>ID</th>
                                    <th>Organization</th>
                                    <th>Venue</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                    <th>Request Duration</th>
                                    <th>Time Requested</th>
                                    <th>Approver</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (displayApprovalRequest($pdo) as $approval): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($approval['approval_id']) ?></td>
                                        <td><?= htmlspecialchars($approval['organization']) ?></td>
                                        <td><?= htmlspecialchars($approval['venue_name']) ?></td>
                                        <td><?= htmlspecialchars($approval['purpose']) ?></td>

                                        <?php if ($approval['status'] === 'pending'): ?>
                                            <td><span class="badge badge-warning"><?= htmlspecialchars($approval['status']) ?></span></td>
                                        <?php elseif ($approval['status'] === 'approved'): ?>
                                            <td><span class="badge badge-success"><?= htmlspecialchars($approval['status']) ?></span></td>
                                        <?php elseif ($approval['status'] === 'rejected'): ?>
                                            <td><span class="badge badge-danger"><?= htmlspecialchars($approval['status']) ?></span></td>
                                        <?php endif; ?>

                                        <td><?= htmlspecialchars('2 days<?php') ?></td>
                                        <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approval['time_requested']))) ?></td>
                                        <td><?= htmlspecialchars('Allester Corton') ?></td>

                                        <td>
                                            <button type="submit" class="btn btn-success btn-sm approve mx-1 approveBtn" data-id="<?= $approval['approval_id'] ?>" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                                            <button type="submit" class="btn btn-danger btn-sm approve mx-1 disapproveBtn" data-id="<?= $approval['approval_id'] ?>" title="Dissapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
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