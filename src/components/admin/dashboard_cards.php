<!-- Dashboard cards header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Dashboards</li>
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
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-primary shadow">
                    <div class="inner">
                        <h3>3</h3>
                        <p>Events</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- Schedules -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success shadow">
                    <div class="inner">
                        <h3>53</h3>
                        <p>Schedules</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- User accounts -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning shadow">
                    <div class="inner">
                        <h3>44</h3>
                        <p>User Accounts</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            <!-- Approved -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger shadow">
                    <div class="inner">
                        <h3>5</h3>
                        <p>Approved</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- Chart Js -->
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h3 class="card-title">Sales</h3>
                            <a href="#">View Report</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex">
                            <p class="d-flex flex-column">
                                <span class="text-bold text-lg">100k</span>
                                <span>Booking over time</span>
                            </p>
                        </div>
                        <!-- /.d-flex -->

                        <div class="position-relative mb-4">
                            <canvas id="sales-chart" height="250"></canvas>
                        </div>

                        <div class="d-flex flex-row justify-content-end">
                            <span class="mr-2">
                                <i class="bi bi-square-fill text-primary mr-2"></i> Total per month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>