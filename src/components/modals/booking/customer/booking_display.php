<!-- Booking details modal -->
<div class="modal fade" id="displayCustomerBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="displayBooking"><b>Booking Details</b></h4>
            </div>

            <!-- Booking details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Number: </dt>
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

<!-- Cancel booking modal -->
<div class="modal fade" id="CustomerBookingCancel" tabindex="-1" role="dialog" aria-labelledby="BookingCancell"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="BookingCancell"><b>Booking Cancellation</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/customer_cancell.php"
                    id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="cancell_id" class="id" >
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

<div class="modal fade" id="reasonCancelationModal" tabindex="-1" role="dialog" aria-labelledby="cancellationReason" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="cancellationReason">Booking Cancellation Notice</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <h4 class="text-center text-danger">Your booking has been cancelled.</h4>
            <p><strong>Reason for Cancellation:</strong></p>
            <ul class="list-unstyled">
            <li>
                <strong>Booking Cancelled by You:</strong> No further action is needed.
            </li>
            <li>
                <strong>Payment Deadline:</strong> All bookings must be paid 30 minutes before the event starts. Your booking may be cancelled because of unpaid payment.
            </li>
            <li>
                <strong>School Event Priority:</strong> We prioritize these events to ensure optimal space utilization.
            </li>
            <li>
                <strong>Schedule Conflict with Paid Booking:</strong> We prioritize confirmed reservations.
            </li>
            <li>
                <strong>Department Event Conflict:</strong> Pending bookings may be cancelled as per our policy.
            </li>
            </ul>
            <p class="text-center">We sincerely apologize for any inconvenience this may cause.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>


<!-- Edit pending booking modal -->
<div class="modal fade" id="editCustomerSched">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking Schedule</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/edit_pending_booking.php" class="form-horizontal" id="update-schedule" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <div class="row">
                        <!-- Event name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                            </div>
                        </div>

                        <!-- Current venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Current venue</label>
                                <input type="text" name="current_venue" class="form-control" id="edit_venue" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- New venue -->
                    <div class="mb-2">
                        <label class="h6" for="request_venue">Change venue</label>
                        <select name="new_venue" class="form-select"style="width: 100%;" id="request_venue" required>
                            <option selected disabled value="">Choose Venue</option>
                            <?= displayVenueOptions($pdo) ?>
                        </select>
                    </div>

                    <div class="row">
                        <!-- Date started -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_started" id="date-start" class="form-control" data-td-target="#event_started" />
                                </div>
                            </div>
                        </div>

                        <!-- Date ended -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-end">End date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_ended" id="date-end" class="form-control" data-td-target="#event_ended" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Start time -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="start_time">Start time</label>
                                <input type="time" name="start_time" id="start_time" class="form-control"/>
                            </div>
                        </div>

                        <!-- End time -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="end_time">End time</label>
                                <input type="time" name="end_time" id="end_time" class="form-control"/>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- No of days -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>
                        </div>

                        <div class="col"> 
                            <!-- Duration /hour input -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration hour.</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <!-- Venue rate/hour input -->
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Venue rate/hour.</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                            </div>
                        </div>

                        <div class="col">
                            <!-- Total Price input -->
                            <div class="mb-2">
                                <label class="h6" for="total_price">Total price.</label>
                                <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Request button -->
                <button class="btn btn-primary btn-sm" form="update-schedule">Update</button>
            </div>
        </div>
    </div>
</div>