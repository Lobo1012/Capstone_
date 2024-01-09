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

<!-- Paid customer booking-->
<div class="modal fade" id="CustomerPaidModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Confirm Payment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/paid_booking.php"
                    id="Paid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="paid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to confirm the payment of <span class="customerName"></span>?</h5>

            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Confirm</button>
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
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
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
                <h4 class="modal-title" id="Cancelledbooking"><b>Cancel Booking</b></h4>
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
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Cancel</button>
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
                    <input type="hidden" name="req_id" class="request_id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to Delete this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-booking-form">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Scheduled customer booking-->
<div class="modal fade" id="customerSchedModal" tabindex="-1" role="dialog" aria-labelledby="Scheduledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Scheduledbooking"><b>Schedule Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/schedule_booking.php"
                    id="Scheduled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="schedule_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Scheduled' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="Scheduled-booking-form">Schedule</button>
            </div>
        </div>
    </div>
</div>

<!-- Unschedule customer booking-->
<div class="modal fade" id="customerUnSchedModal" tabindex="-1" role="dialog" aria-labelledby="Unschedulebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unschedulebooking"><b>Unschedule Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unschedule_booking.php"
                    id="Unschedule-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="unschedule_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Unschedule' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Unschedule-booking-form">Unschedule</button>
            </div>
        </div>
    </div>
</div>

<!-- Customer edit booking form -->
<div class="modal fade" id="editCustomerSched">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking Schedule</b></h4>
            </div>

            <div class="modal-body">
            <form action="../components/core/admin/booking/customer_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                                <!-- Hidden ID -->
                                <input type="hidden" class="id" name="id">
                            <div class="row">
                                <div class="col">
                                <!-- Event name input -->
                                    <div class="mb-2">
                                        <label class="h6" for="event">Event name</label>
                                        <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="event">Current Venue</label>
                                        <input type="text" name="event_name" class="form-control" id="edit_venue" readonly>
                                    </div>
                                </div>
                            </div>
                                <div class="mb-2">
                                    <label class="h6" for="request_venue">Change Venue</label>
                                    <select name="venue_name" class="form-select"style="width: 100%;" id="request_venue">
                                        <option selected disabled value="">Choose Venue</option>
                                        <?= displayVenueOptions($pdo) ?>
                                    </select>
                                </div>

                            <div class="row">
                                <div class="col">
                                <!-- Date started -->
                                    <div class="mb-2">
                                        <label class="h6" for="date-start">Start date</label>
                                        <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                            <input name="date_started" type="date" id="date-start" class="form-control" data-td-target="#event_started" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <!-- Event ended -->
                                    <div class="mb-2">
                                        <label class="h6" for="date-end">End date</label>
                                        <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                            <input  name="date_ended" type="date" id="date-end" class="form-control" data-td-target="#event_ended" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                                <div class="row">
                                    <!-- Start time -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6" for="start_time">Start time</label>
                                            <input type="time" name="start_time" id="start_time" class="form-control" step="3600"/>
                                        </div>
                                    </div>

                                    <!-- End time -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6" for="end_time">End time</label>
                                            <input type="time" name="end_time" id="end_time" class="form-control" step="3600"/>
                                        </div>
                                    </div>      
                                </div>
                        <div class="row">
                            <div class="col">
                                <!-- No of days -->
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
                <button class="btn btn-primary btn-sm" form="editBooking">Update</button>
            </div>
        </div>
    </div>
</div>