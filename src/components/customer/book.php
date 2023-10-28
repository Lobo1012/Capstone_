<!-- Booking header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Bookings</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php">Home</a></li>
                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item active">My Bookings</li>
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
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i>Book</button>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Venue</th>
                                        <th>Venue Fee</th>
                                        <th>Equipments</th>
                                        <th>Equipment Fee</th>
                                        <th>Total Payment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerBookingById($pdo) as $booking): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                                            <td><?//= htmlspecialchars($booking['venue_name']) ?></td>
                                            <td>₱<?//= htmlspecialchars($booking['venueTotal_fee']) ?></td>
                                            
                                            <td><?= htmlspecialchars(date('m/d/Y g:i A', strtotime($booking['equipments']))) ?></td>
                                            
                                            <td>₱<?= htmlspecialchars($booking['totalEquipmentFee']) ?></td>
                                            
                                            <td>₱<?= htmlspecialchars($booking['totalPaymetFee']) ?></td>
                                            
                                            <td>  
                                                <button class="btn btn-secondary btn-sm booking-details" data-id="<?= $booking['booking_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm booking-edit" data-id="<?= $booking['booking_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                                <button class="btn btn-warning btn-sm booking-pay" data-id="<?= $booking['booking_id'] ?>" title="Proceed Payment""><i class="bi bi-credit-card" ></i></button>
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