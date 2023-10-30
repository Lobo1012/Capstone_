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
                            <button class='btn btn-primary btn-sm book'><i class="bi bi-plus-lg"></i>Book</button>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th class="h6">Booking ID</th>
                                        <th class="h6">Venue</th>
                                        <th class="h6">Venue Fee</th>
                                        <th class="h6">Equipments</th>
                                        <th class="h6">Equipment Fee</th>
                                        <th class="h6">Total Payment</th>
                                        <th class="h6">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (getCustomerBookingById($pdo) as $booking): ?>
                                        <tr>
                                            <td class="small"><?= htmlspecialchars($booking['booking_id']) ?></td>
                                            <td class="small"><?//= htmlspecialchars($booking['venue_name']) ?></td>
                                            <td class="small">₱<?//= htmlspecialchars($booking['venueTotal_fee']) ?></td>
                                            
                                            <td class="small"><?= htmlspecialchars($booking['equipments']) ?></td>
                                            
                                            <td class="small">₱<?= htmlspecialchars($booking['totalEquipmentFee']) ?></td>
                                            
                                            <td class="small">₱<?= htmlspecialchars($booking['totalPaymetFee']) ?></td>
                                            
                                            <td>  
                                                <button class="btn btn-secondary btn-sm booking-details" data-id="<?= $booking['booking_id'] ?>" title="Details"><i class="bi bi-search"></i></button>
                                                <button class="btn btn-primary btn-sm booking-edit" data-id="<?= $booking['booking_id'] ?>" title="Edit"><i class="bi bi-pen-fill"></i></button>
                                                <button class="btn btn-success btn-sm booking-pay" data-id="<?= $booking['booking_id'] ?>" title="Proceed Payment""><i class="bi bi-credit-card-fill"></i></button>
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