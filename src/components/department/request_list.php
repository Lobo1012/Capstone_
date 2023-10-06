<div class="content-wrapper">
    <!-- Content Header (Page header) -->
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
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="card card-outline card-dark shadow">
                            <div class="card-header">
                                <h3 class="card-title">Approved by $name</h3>
                            </div>
                            <div class="card-header ">
                                <button class='btn btn-primary btn-sm request'><i class="bi bi-plus-lg"></i> Request</button>
                            </div>
                            <div class="card-body">
                                <table id="example" class="table">
                                    <thead>
                                        <tr>
                                            <th>Organization</th>
                                            <th>Venue</th>
                                            <th>Purpose</th>
                                            <th>Status</th>
                                            <th>Time Requested</th>
                                            <th>Time Approved</th>
                                            <th>Time Rejected</th>
                                            <th>Time Cancelled</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            function fetchApprovalResult($pdo) {
                                                foreach(displayApprovalRequest($pdo) as $approval) {
                                                    echo "<tr>";
                                                    echo "<td>{$approval['organization']}</td>";
                                                    echo "<td>{$approval['venue']}</td>";
                                                    echo "<td>{$approval['purpose']}</td>";
                                                    echo "<td><span class=\"badge badge-primary p-2\">{$approval['status']}</span></td>";
                                                    echo "<td>{$approval['time_requested']}</td>";
                                                    echo "<td>{$approval['time_approved']}</td>";
                                                    echo "<td>{$approval['time_rejected']}</td>";
                                                    echo "<td>{$approval['time_cancelled']}</td>";
                                                    echo "</tr>";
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
        </div>
    </section>
</div>