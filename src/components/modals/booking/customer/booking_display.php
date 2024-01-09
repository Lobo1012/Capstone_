<!-- Bookings display -->
<div class="modal fade" id="displayCustomerBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="displayBooking"><b>Booking Details</b></h4>
            </div>

            <!-- Booking details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Booking ID: </dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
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
                </dl>
            </div>

        <div class="modal-footer">
            <!-- Close button -->
            <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>
</div>