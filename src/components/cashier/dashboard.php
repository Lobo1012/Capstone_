<!-- Dashboard cards header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Dashboard</h3>
            </div>
            
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../cashier/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Dashboards</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard cards content -->
<section class="content">
    <div class="container-fluid">
        <!-- Events -->
        <div class="row">
            <!-- Schedules -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success shadow">
                    <div class="inner">
                        <h3><?=getTotalApproved($pdo)?></h3>
                        <p class="small">Paid Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <a href="../cashier/customer-approval.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning shadow">
                    <div class="inner">
                        <h3><?=getTotalEvents($pdo)?></h3>
                        <p class="small">Pending Payments</p>
                    </div>
                    <div class="icon">
                        <i class="nav-icon bi bi-hourglass-split"></i>
                    </div>
                    <a href="../cashier/pending.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- User accounts -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-primary shadow">
                    <div class="inner">
                        <h3><?=getTotalPending($pdo)?></h3>
                        <p class="small">GCash Payments</p>
                    </div>
                    <div class="icon">  
                        <i class="bi bi-credit-card-2-front-fill"></i>
                    </div>
                    <a href="../cashier/gcash.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- Approved -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger shadow">
                    <div class="inner">
                        <h3><?=getTotalUsers($pdo)?></h3>
                        <p class="small">Walk-in Payments</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-cash"></i>
                    </div>
                    <a href="../cashier/walk-in.php" class="small-box-footer small">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- ApexChart Js Total Profit Per month-->
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <div class="position-relative mb-4">
                            <div id="profit"></div>
                        </div>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</section>