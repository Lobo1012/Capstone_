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
                    <dt class="col-sm-3">Start Date: </dt>
                    <dd id="display_event_started" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">End Date: </dt>
                    <dd id="display_event_ended" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time: </dt>
                    <dd id="display_time" class="col-sm-9 font-weight-normal"></dd>
                    <!--Event Duration -->
                    <dt class="col-sm-3">Event Duration (Hr/s): </dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue Total: </dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Booking Status: </dt>
                    <dd id="display_booking_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Status: </dt>
                    <dd id="display_payment_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Type: </dt>
                    <dd id="display_payment_type" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Total Payment Fee: </dt>
                    <dd  class="col-sm-9 font-weight-normal totalPayment"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Cancelled customer booking-->
<div class="modal fade" id="CustomerBookingCancel" tabindex="-1" role="dialog" aria-labelledby="Cancelledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Cancelledbooking"><b>Cancel Customer Booking</b></h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to cancel the booking of <span class="customerName text-primary"></span>?</h5>

                <form action="../components/core/admin/booking/customer_booking/admin/cancel_pending_booking.php"
                    id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                    <div class="form-group">
                    <label class="h6" for="reason">Reason:</label>
                    <div class="mb-2">
                        <textarea type="text" name="message" class="form-control mt-2" placeholder="Please specify the reason for Cancellation."></textarea>
                    </div>
                </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete cust