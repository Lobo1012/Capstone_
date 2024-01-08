<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <!-- <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Venue Details</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Venue Details</p></li>
                </ol>
            </div>
        </div> -->
    </div>
</section>

<section class="content">
    <div class="container">
        <h1 class="text-center mt20">Payment Details</h1>
        <div class="row justify-content-center">
            <div class="col-sm-8 mt20">
                <!-- <h4>Payment Details</h4> -->
                <table class="table table-bordered mt20">
                    <thead>
                        <th>Event Name</th>
                        <th>Venue</th>
                        <th>Event Duration</th>
                        <th>Venue rate per hour.</th>
                        <th>Total Price</th>
                    </thead>
                    <tbody>
                        <?php
                            
                            $booking_id = $_GET['booking_id'];
                            $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_id = :booking_id');
                            $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
                            $stmt->execute();
                            $payment_details = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            // Output table rows
                            if ($payment_details) {
                                echo "
                                    <tr>
                                        <td>" . $payment_details['event_name'] . "</td>
                                        <td>" . $payment_details['venue_name'] . "</td>
                                        <td>" . number_format(intval($payment_details['event_duration'] . 0), ($payment_details['event_duration'] % 1 !== 0) ? 2 : 0) . " hour/s</td>
                                        <td> ₱" . number_format($payment_details['venueTotal_fee'], 2) . "</td>
                                        <td> ₱" . number_format($payment_details['totalPaymentFee'], 2) . "</td>
                                    </tr>
                                ";
                            } else {
                                // Handle the case where no booking details are found
                                echo "Booking details not found.";
                            }
                            
                            ?>
                        
                        <tr>
                            <td colspan="5" align="center"><span id="paypal-button"></span></td>
                        </tr>
                    </tbody>
                </table>
                <button class='btn btn-danger'>Cancel Payment</button>
                <br>
                <hr>
                <p><span class='text-warning'><b>Please be aware!</b></span> 
                    If you choose to cancel your payment for this booking, it will unfortunately result in the automatic cancellation of your reservation. This ensures fairness and allows us to make the reserved time and resources available to other interested guests.</span>
                </p> 
                <hr>          
            </div>
        </div>
    </div>
</section>