<!-- Bookings display -->
<div class="modal fade" id="displayDeptBookingModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="displayBooking"><b>Booking details</b></h4>
            </div>

            <!-- Booking details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Number: </dt>
                    <dd id="deptReferenceNumber" class="col-sm-9 font-weight-normal bookingReference"></dd>
                    <dt class="col-sm-3">Event Name: </dt>
                    <dd id="eventNamedisplay" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="eventVenuedisplay" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Start Date: </dt>
                    <dd id="eventStartDate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">End Date: </dt>
                    <dd id="eventEndDate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time: </dt>
                    <dd id="eventTime" class="col-sm-9 font-weight-normal"></dd>
                    <!--Event Duration -->
                    <dt class="col-sm-3">Event Duration (Hr/s): </dt>
                    <dd id="eventDurationdisplay" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Booking Status: </dt>
                    <dd id="eventStatusdisplay" class="col-sm-9 font-weight-normal"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>