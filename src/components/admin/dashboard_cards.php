<!-- Dashboard cards header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Dashboard</h3>
            </div>
            
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Dashboard</p></li>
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
                <div class="small-box bg-gradient-primary shadow text-white">
                    <div class="inner">
                        <h3><?= getTotalEvents($pdo)?></h3>
                        <p class="small">Events</p>
                    </div>

                    <div class="icon">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <a href="../admin/calendar.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- Schedules -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success shadow text-white">
                    <div class="inner">
                        <h3><?= getTotalOngoing($pdo) ?></h3>
                        <p class="small">Ongoing Events</p>
                    </div>

                    <div class="icon">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <a href="../admin/calendar.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- User accounts -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-warning shadow text-white">
                    <div class="inner">
                        <h3><?= getTotalPending($pdo) ?></h3>
                        <p class="small">Pending Bookings</p>
                    </div>

                    <div class="icon">  
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <a href="customer-pending-bookings.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>

            <!-- Approved -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-danger shadow text-white">
                    <div class="inner">
                        <h3><?= getTotalUsers($pdo)?></h3>
                        <p class="small">User Accounts</p>
                    </div>

                    <div class="icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <a href="../admin/customer-account.php" class="small-box-footer small">More Info <i class="bi bi-arrow-right-circle-fill"></i></a>
                </div>
            </div>
            
            <!-- ApexChart Js Total Book in Specific Venue-->
            <!-- <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header">
                    </div>
                    <div class="card-body">
                        <div class="position-relative mb-4">
                            <div id="approved"></div>
                        </div>
                    </div>
                </div>
            </div>  -->
        </div>
    </div>
</section>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-body">
                    <form id="filter-form">
                        <div class="row align-items-end">
                            <div class="col-lg-2">
                                <div class="mb-2">
                                    <?php
                                            // Get the current year
                                            $currentYear = date('Y');
                                            ?>
                                            <label for="year" class="text-muted h6">Choose Year: 
                                                <span class="text-primary"><?php echo !empty($_GET['year']) ? ucfirst($_GET['year']) : $currentYear; ?></span>
                                            </label>
                                    <select class="form-control" style="width: 100%;" name="year" id="year" required>
                                        <?php
                                        // Loop through years from 2020 to the current year
                                        for ($year = 2020; $year <= $currentYear; $year++) {
                                        // Set the selected attribute for the current year
                                        $selected = ($year == $currentYear) ? 'selected' : '';
                                        echo "<option value=\"$year\" $selected>$year</option>";
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="mb-2">
                                    <button class="btn btn-sm-block btn-primary"><i class="bi bi-filter"></i> Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>    
                </div>
            </div>
            <!-- ApexChart Js Total Profit Per month-->
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="position-relative mb-4">
                            <div id="books"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ApexChart Js Total Profit Per month-->
            <div class="col-lg-6">
                <div class="card shadow">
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
