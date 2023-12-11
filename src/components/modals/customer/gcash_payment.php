<!-- View Data -->
<div class="modal fade" id="displayCustomerBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Booking ID: </dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
                    <!-- <dt class="col-sm-3">Transaction Date: </dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd> -->
                    <dt class="col-sm-3">Customer Name: </dt>
                    <dd id="display_customerName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event Name: </dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event Start: </dt>
                    <dd id="display_event_started" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event End: </dt>
                    <dd id="display_event_ended" class="col-sm-9 font-weight-normal"></dd>
                    <!--Event Duration -->
                    <dt class="col-sm-3">Event Duration (Hr/s): </dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Equipments: </dt>
                    <dd id="display_equipments" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue Total: </dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Equipments Total: </dt>
                    <dd id="display_equipmentTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Booking Status: </dt>
                    <dd id="display_booking_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Status: </dt>
                    <dd id="display_payment_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Type: </dt>
                    <dd id="display_payment_type" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Total Amount: </dt>
                    <dd id="display_totalAmount" class="col-sm-9 font-weight-normal"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="GcashConfirmModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="Paidbooking"><b>Confirm GCash Payment</b></h4>
        </div>

        <div class="modal-body">
            <form action="../components/core/admin/booking/customer/gcash_payment.php"
                    id="Paid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="paid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
            </form>
            <h5 class="bold description">
            Please double-check the reference number below.
            </h5>
            <p>
            Reference number: <span id="reference_number" class="font-weight-bold text-primary"></span>
            </p>
            <p>
            Sender: <span id="sender" class="font-weight-bold text-default"></span>
            </p>
            <p>
            Are you sure you want to confirm this Gcash payment and mark the booking as 'Paid'?
            </p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            <button class="btn btn-primary btn-sm" form="Paid-booking-form">Confirm & Mark Paid</button>
        </div>
        </div>
    </div>
</div>


<!-- Unpaid customer booking-->
<div class="modal fade" id="UndoGcashPaidModal" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Undo Paid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/undo_booking.php"
                    id="Unpaid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="unpaid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'processing' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Undo</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="notifyCustomerModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="DisapproveRequest">Unverify GCash Payment</h4>
        </div>
        <div class="modal-body">
            <h5 class="bold description">Do you want to mark as 'unverified' this GCash payment?</h5>
            <br>
            <form action="../components/core/admin/booking/customer/notifyCustomer.php"
            id="notify-form" method="POST">
            <div class="form-group">
                <label class="h6" for="reason">Reason:</label>
                <br>
                <div class="custom-control custom-radio">
                <input type="radio" id="gcash_not_found" name="reason" value="Your Sent via GCash reference number is not found in our GCash transaction history. Please check if the reference number is correct and update it if there is any typo." class="custom-control-input" required>
                <label class="custom-control-label" for="gcash_not_found">GCash reference number is not found in the transaction history.<span class="text-muted">
                    The customer will be advised to check if their reference number is correct and update it if there is a typo.
                </span></label>
                </div>
                <div class="custom-radio custom-control">
                <input type="radio" id="other_reason" name="reason" value="other" class="custom-control-input" required>
                <label class="custom-control-label" for="other_reason">Other reason (please specify):</label>
                <br>
                <textarea type="text" name="message" class="form-control" id="message" placeholder="Please specify the reason for Unverified." disabled></textarea>
                </div>
            </div>
            <input type="hidden" name="reject_id" class="id">
            <input type="hidden" name="customer_id" class="booker_id">
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            <button class="btn btn-danger btn-sm" form="notify-form">Send</button>
        </div>
        </div>
    </div>
</div>



