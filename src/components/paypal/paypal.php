<section class="content">
    <div class="container text-justify">
        <div class="row align-items-center justify-content-center">
                <div class="col-sm-12 col-md-6">
                    <div class="card rounded-lg shadow">
                        <div class="card-header">
                            <h1 class="text-center mt-4">Payment Details</h1>
                        </div>
                        <div class="card-body">
                            <?php
                                $booking_id = $_GET['booking_id'];
                                $stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_id = :booking_id');
                                $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
                                $stmt->execute();
                                $payment_details = $stmt->fetch(PDO::FETCH_ASSOC);

                                // Output table rows
                                if ($payment_details) {
                                    echo "
                                        <ul class=\"list-group mb-3\">
                                            <li class=\"list-group-item d-flex justify-content-between lh-condensed\">
                                            <div>
                                                <h6 class=\"my-1\">Event Name</h6>
                                            </div>
                                            <span class=\"text-muted\">" . $payment_details['event_name'] . "</span>
                                            </li>
                                            <li class=\"list-group-item d-flex justify-content-between lh-condensed\">
                                            <div>
                                                <h6 class=\"my-1\">Venue</h6>
                                            </div>
                                            <span class=\"text-muted\">" . $payment_details['venue_name'] . "</span>
                                            </li>
                                            <li class=\"list-group-item d-flex justify-content-between lh-condensed\">
                                            <div>
                                                <h6 class=\"my-1\">Event Duration</h6>
                                            </div>
                                            <span class=\"text-muted\">" . number_format(intval($payment_details['event_duration'] . 0), ($payment_details['event_duration'] % 1 !== 0) ? 2 : 0) . " hour/s </span>
                                            </li>
                                            <li class=\"list-group-item d-flex justify-content-between lh-condensed\">
                                            <div>
                                                <h6 class=\"my-1\">Venue rate per hour</h6>
                                            </div>
                                            <span class=\"text-muted\">₱" . number_format($payment_details['venueTotal_fee'], 2) . "</span>
                                            </li>
                                            <li class=\"list-group-item d-flex justify-content-between\">
                                                <span><strong>Total Payment</strong></span>
                                                <strong>₱" . number_format($payment_details['totalPaymentFee'], 2) . "</strong>
                                            </li>
                                        </ul>
                                    ";
                                } else {
                                    // Handle the case where no booking details are found
                                    echo "Booking details not found.";
                                }
                                ?>
                                <div class="text-center mt-2 mb-2">
                                    <span id="paypal-button"></span>
                                </div> 
                                <div class="text-center mt-2 mb-2">
                                    <a type="submit" class="btn btn-danger btn-block" href="../components/core/admin/booking/customer_booking/cancell_payment.php?booking_id=<?=$booking_id?>">Cancel</a>
                                </div> 
                                <p class="small"><span class="text-center text-warning"><b>Please be aware!</b></span>
                                    If you choose to cancel your payment for this booking, it will unfortunately result in the automatic cancellation of your reservation. This ensures fairness and allows us to make the reserved time and resources available to other interested guests.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>