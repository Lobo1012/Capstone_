<!-- Customer event book form -->
<div class="modal fade" id="customerBookPaymentModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking Information</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/payment.php" class="form-horizontal" id="bookpayment" method="POST" autocomplete="on" enctype="multipart/form-data">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="booking_id">
                    <input type="hidden" name="book_by"  value="<?=$_SESSION['customer_name']?>">
                    <input type="hidden" name="role"  value="<?=$_SESSION['customer_role']?>">
                    <input type="hidden" id="description" name="description">

                        <div class="row gutters">
                            <!-- GCash records -->
                            <div class="col col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                                <?php
                                    // Check if GCash data exists
                                    if ($gcash) {
                                        $gcash_id = $gcash['gcash_id'];
                                        $gcash_number = $gcash['gcash_number'];
                                        $gcash_qr = $gcash['gcash_qr'];
                            
                                        // Output HTML with GCash data
                                        if ($gcash_qr) {
                                            echo '<img src="../../src/uploads/gcash/' . htmlspecialchars(strval($gcash_id)) . '/' . htmlspecialchars($gcash_qr) . '" class="img-fluid img-thumbnail rounded-sm mx-auto d-block" width="200px" height="200px" alt="GCash QR">';
                                            echo '<h6 class="text-center text-primary mt-2 mb-4"><i class="modal-icon bi bi-check-circle"></i> GCash:'. htmlspecialchars($gcash_number) .'</h6>';
                                        } else {
                                            echo '<img src="../assets/image/gcashQR.jpg" class="img-fluid img-thumbnail rounded-sm mx-auto d-block" width="200px" height="200px" alt="GCash QR">';
                                            echo '<h6 class="text-center text-primary mt-2 mb-4"><i class="modal-icon bi bi-check-circle"></i> GCash: 09619602740</h6>';
                                        }
                                    } 
                                ?>
                            </div>

                            <!-- Event Name input -->
                            <div class="col-xl-9">
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Event Name</label>
                                            <input type="text" name="event_name" class="form-control" id="bookEventName" readonly>
                                        </div>
                                    </div>

                                    <!-- Organization input -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Organization</label>
                                            <input type="text" name="organization" class="form-control" id="bookOrg" readonly>
                                        </div>
                                    </div>      
                                </div>

                                <!-- Event type input -->
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Event Type</label>
                                            <input type="text" name="event_type" class="form-control" id="bookEventType" readonly>
                                        </div>
                                    </div>
                                    <!-- venue input -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Venue</label>
                                            <input type="text" name="venue_name" class="form-control" id="bookVenueName" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Event start datetime -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Event Started</label>
                                            <input  name="event_start" id="bookEventStart" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <!-- Event end datetime -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6">Event Ended</label>
                                            <input  name="event_end" id="bookEventEnd" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Equipments input -->
                                <div class="form-group">
                                    <label class="h6">Equipments</label>
                                        <input  name="equipment" id="bookEquipments" class="form-control" readonly>
                                    </div>

                                <!-- Total price input -->
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6" >Total Payment Price</label>
                                            <input type="text" name="total_price" class="form-control" id="bookTotal_payment" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Equipments input -->
                                <div class="form-group">
                                    <label class="h6">Reference No (For Gcash Payment)</label>
                                        <input type="number" name="reference_number" id="referenceNo" class="form-control">
                                    </div>
                                <div class="form-group">
                                    <label class="h6" for="screenshot">Payment Screenshot (For Gcash Payment)</label>
                                        <div class="custom-file">
                                            <input type="file" name="screenshot" class="custom-file-input" id="screenshot">
                                                <label class="custom-file-label" for="screenshot">Choose Photo</label>
                                        </div>
                                </div>
                                <hr>
                                <!-- Payment option select -->
                                <div class="form-group">
                                    <label class="h6" for="payment_option">Payment Options</label>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash'>
                                            <label class="form-check-label" for="payment_option1">Cash (Walk-in Payment)</label>
                                        </div>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'GCash' checked>
                                            <label class="form-check-label" for="payment_option2">GCash (Online Payment)</label>
                                        </div>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option3" value = 'Pay Later' checked>
                                            <label class="form-check-label" for="payment_option3">Pay Later</label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="bookpayment">Submit</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentMethodsInfoModal" tabindex="-1" role="dialog" aria-labelledby="paymentMethodsInfo" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="paymentMethodsInfo">Payment Method Information</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p><strong>Cash (Walk-in payment):</strong> Settle your payment in person using physical bills and coins. Visit our location and hand over the exact amount to our friendly cashier. Perfect for immediate transaction confirmation.</p>
            <p><strong>GCash (Online payment):</strong> Pay conveniently through your phone using GCash, the Philippines' leading mobile wallet. Scan our QR code, input the amount, and send the payment. Enjoy fast, secure, and contactless transactions.</p>
            <p><strong>Pay Later:</strong> For immediate bookings with no existing schedule availability, like playing basketball today, we offer a "Pay Later" option. Your reservation will be secured, but final payment will be arranged on a later date. You'll receive detailed instructions on how and when to pay directly to our staff.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>









