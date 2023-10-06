<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>My Bookings</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                        <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                        <li class="breadcrumb-item active">My Bookings</li>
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
                                <h3 class="card-title">Approved by <?= '$name' ?></h3>
                            </div>
                            <div class="card-header ">
                                <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i> Book</button>
                            </div>
                            <div class="card-body">
                                <table id="example" class="table">
                                    <thead>
                                        <tr>
                                            <th>Event</th>
                                            <th>Organization</th>
                                            <th>Description</th>
                                            <th>Venue</th>
                                            <th>Event Started</th>
                                            <th>Event Ended</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            function fetchBookingResult($pdo) {
                                                foreach(displayBookings($pdo) as $booking) {
                                                    echo "<tr>";
                                                    echo "<td>{$booking['event']}</td>";
                                                    echo "<td>{$booking['organization']}</td>";
                                                    echo "<td>{$booking['description']}</td>";
                                                    echo "<td>{$booking['venue']}</td>";
                                                    echo "<td>{$booking['event_started']}</td>";
                                                    echo "<td>{$booking['event_ended']}</td>";
                                                    echo "</tr>";
                                                }
                                            }

                                            fetchBookingResult($pdo);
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