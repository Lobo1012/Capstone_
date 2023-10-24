<!-- Requests header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Request</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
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
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Request Duration</th>
                                        <th>Time Requested</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getDepartmentRequestById($pdo) as $approvals): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($approvals['organization']) ?></td>
                                            <td><?= htmlspecialchars($approvals['venue_name']) ?></td>
                                            <td><?= htmlspecialchars($approvals['description']) ?></td>

                                            <?php if ($approvals['status'] === 'pending'): ?>
                                                <td><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($approvals['status'])) ?></span></td>
                                            <?php elseif ($approvals['status'] === 'approved'): ?>
                                                <td><span class="badge badge-success"><?= htmlspecialchars(ucfirst($approvals['status'])) ?></span></td>
                                            <?php elseif ($approvals['status'] === 'rejected'): ?>
                                                <td><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($approvals['status'])) ?></span></td>
                                            <?php endif; ?>

                                            <td><?= htmlspecialchars('2 days') ?></td>
                                            <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($approvals['time_requested']))) ?></td>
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