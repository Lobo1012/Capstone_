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

<!-- Cancel booking modal -->
<div class="modal fade" id="DeptBookingCancel" tabindex="-1" role="dialog" aria-labelledby="BookingCancell"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="BookingCancell"><b>Booking Cancellation</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department_booking/department_cancell.php"
                    id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id">
                </form>

                <h5 class="bold description">Are you sure you want to cancell your booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>