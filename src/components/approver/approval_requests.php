<!-- Approval Requests Header -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Approval Requests</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="../approver/home.php">Home</a></li>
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
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    function fetchApprovalResult($pdo) {
                                        function countdown($days) {
                                            $seconds = $days * 24 * 60 * 60;
                                            $hours = floor($seconds / 3600);
                                            $seconds %= 3600;
                                            $minutes = floor($seconds / 60);
                                            $seconds %= 60;

                                            return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
                                        }


                                        // Count down 1 minute
                                        $countdown = countdown(2);

                                        foreach(displayApprovalRequest($pdo) as $approval) { ?>
                                        <tr>
                                            <td><?= $approval['organization'] ?></td>
                                            <td><?= $approval['venue'] ?></td>
                                            <td><?= $approval['purpose'] ?></td>
                                            <td>
                                                <?php if ($countdown === 0): ?>
                                                    <span class="badge badge-primary"><?= 'Expired' ?></span>
                                                <?php elseif ($approval['status'] === 'pending'): ?>
                                                    <span class="badge badge-warning"><?= $approval['status'] ?></span>
                                                <?php elseif ($approval['status'] === 'approved'): ?>
                                                    <span class="badge badge-success"><?= $approval['status'] ?></span>
                                                <?php elseif ($approval['status'] === 'rejected'): ?>
                                                    <span class="badge badge-danger"><?= $approval['status'] ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>     
                                                <span id="countdown-<?= $approval['id'] ?>"><?= $countdown ?></span>
                                                <script>
                                                  // Update the countdown every second
                                                  setInterval(function() {
                                                    var countdownElement = document.getElementById('countdown-<?= $approval['id'] ?>');
                                                    var countdown = countdownElement.innerHTML.split(':');

                                                    // Decrement the seconds
                                                    countdown[2]--;

                                                    // If the seconds are zero, decrement the minutes
                                                    if (countdown[2] < 0) {
                                                      countdown[2] = 59;
                                                      countdown[1]--;
                                                    }

                                                    // If the minutes are zero, decrement the hours
                                                    if (countdown[1] < 0) {
                                                      countdown[1] = 59;
                                                      countdown[0]--;
                                                    }

                                                    // If the hours are zero, the countdown is finished
                                                    if (countdown[0] < 0) {
                                                      countdown[0] = 0;
                                                      countdown[1] = 0;
                                                      countdown[2] = 0;
                                                    }

                                                    // Update the countdown element
                                                    countdownElement.innerHTML = countdown.join(':');
                                                  }, 1000);
                                                </script>
                                          </td>
                                          <td><?= $approval['time_requested'] ?></td>
                                          <td><?= $approval['time_approved'] ?></td>
                                          <td><?= $approval['time_rejected'] ?></td>
                                          <td><?= $_SESSION['approver_name'] ?></td>
                                          <td>
                                            <button class='btn btn-success btn-sm approve'><i class="bi bi-hand-thumbs-up-fill"></i> Approve</button>
                                            <button class='btn btn-danger btn-sm disapprove'><i class="bi bi-hand-thumbs-down-fill"></i> Disapprove</button>
                                          </td>
                                        </tr>
                                        <?php
                                        }
                                    }
                                    fetchApprovalResult($pdo);
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>