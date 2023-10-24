<!-- Bookings header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Booking List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">Booking List</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Bookings content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                // Iterates over the approval requests and displays them in a table.
                                foreach(displayBookings($pdo) as $booking) {
                                    echo '<tr>';
                                    echo '<td>' . $booking['event_name'] . '</td>';
                                    echo '<td>' . $booking['organization'] . '</td>';
                                    echo '<td>' . $booking['description'] . '</td>';
                                    echo '<td>' . $booking['venue_name'] . '</td>';
                                    echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_started'])) . '</td>';
                                    echo '<td>' . date('m/d/Y g:i A', strtotime($booking['event_ended'])) . '</td>';
                                    echo '<td>    
                                            <button class="btn btn-secondary btn-sm details"><i class="bi bi-search"></i></button>
                                            <button class="btn btn-primary btn-sm edit"><i class="bi bi-pen-fill"></i></button>
                                            <button class="btn btn-danger btn-sm delete"><i class="bi bi-trash-fill"></i></button>
                                        </td>';
                                    echo '</tr>';
                                }
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>