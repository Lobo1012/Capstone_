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
                    <dt class="col-sm-3">Reference ID: </dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Transaction Date: </dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Customer Name: </dt>
                    <dd id="display_customerName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event Name: </dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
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

<!-- Paid customer booking-->
<div class="modal fade" id="CustomerPaidModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Paid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/paid_booking.php"
                    id="Paid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="paid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Paid' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Paid</button>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid customer booking-->
<div class="modal fade" id="CustomerUnpaidModal" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Unpaid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unpaid_booking.php"
                    id="Unpaid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="unpaid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Unpaid' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Unpaid</button>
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
                <h4 class="modal-title" id="Cancelledbooking"><b>Cancell Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/cancelled_booking.php"
                    id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="cancelled_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Cancelled' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete customer booking-->
<div class="modal fade" id="CustomerDeleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deletebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deletebooking"><b>Delete Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/delete_booking.php"
                    id="delete-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete_id" class="id" >
                </form>

                <h5 class="bold description">Do you want to Delete this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-booking-form">Delete</button>
            </div>
        </div>
    </div>
</div>
