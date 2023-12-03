<!-- Booking header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>My Bookings</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">My Bookings</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Booking content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header ">
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i> Book</button>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th><h6>Booking ID</h6></th>
                                        <th><h6>Event Name</h6></th>
                                        <th><h6>Venue</h6></th>
                                        <th><h6>Equipments</h6></th>
                                        <th><h6>Status</h6></th>
                                        <th><h6>Actions</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getDepartmentBookingById($pdo) as $booking): ?>
                                        <tr>
                                            <td><p class="small"><?= htmlspecialchars($booking['booking_id']) ?></p></td>
                                            <?php $request_id = $booking['deptRequest_id'];
                                            $department_id = $booking['department_id'];
                                            $booking_id = $booking['booking_id'];
                                            $status = $booking['status']; ?>
                                            <?php foreach (getDepartmentRequestById( $pdo, $request_id)as $request): ?>
                                                <td><p class="small"><?= htmlspecialchars($request['event_name']) ?></p></td>
                                                <td><p class="small"><?= htmlspecialchars($request['venue_name']) ?></p></td>
                                                <td><p class="small"><?= htmlspecialchars($request['equipments']) ?></p></td>
                                            <?php endforeach; ?>
                                            <?php if ($status  === 'pending'): ?>
                                                <td><p class="small"><span class="badge badge-warning"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'scheduled'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'unscheduled'): ?>
                                                <td><p class="small"><span class="badge badge-danger"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'ongoing'): ?>
                                                <td><p class="small"><span class="badge badge-success"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php elseif ($status  === 'ended'): ?>
                                                <td><p class="small"><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($status )) ?></span></p></td>
                                            <?php endif; ?>  
                                            <td>
                                                <?php if ($status === 'pending'): ?>
                                                    <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <button class="btn btn-success btn-sm deptbook-confirm" data-id="<?= $request_id ?>" title="Confirm Booking"><i class="bi bi-check-square-fill" ></i></button>
                                                <?php elseif ($status === 'scheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/departmentContract.php?department_id=<?= $department_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($status === 'ongoing'): ?>
                                                    <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/departmentContract.php?department_id=<?= $department_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($status === 'ended'): ?>
                                                    <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
                                                    <a class="btn btn-primary btn-sm" href="../components/core/admin/pdf/departmentContract.php?department_id=<?= $department_id?> & booking_id= <?= $booking_id ?> & request_id= <?= $request_id ?>" title="Contract PDF"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <?php elseif ($status === 'unscheduled'): ?>
                                                    <button class="btn btn-secondary btn-sm deptbook-details" data-id="<?= $request_id ?>" title="Details"><i class="bi bi-search"></i></button>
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
    </div> 
</section>

