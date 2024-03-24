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
                    <dt class="col-sm-3">Booking Id</dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Customer Name</dt>
                    <dd id="display_customerName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Name</dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue</dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Start Date</dt>
                    <dd id="display_event_started" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">End Date</dt>
                    <dd id="display_event_ended" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Time</dt>
                    <dd id="display_time" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Duration (Hr/s)</dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue Total</dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Booking Status</dt>
                    <dd id="display_booking_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Status</dt>
                    <dd id="display_payment_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Type</dt>
                    <dd id="display_payment_type" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Total Payment Fee</dt>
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

<!-- Confirm Payment Modal -->
<div class="modal fade" id="CustomerPaidModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Confirm Payment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/paid_booking.php" id="Paid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="paid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to confirm the payment of "<span class="customerName text-primary"></span>"?</h5>

            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Confirm Button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Notify Customer Payment Modal -->
<div class="modal fade" id="notifyCustomerModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest">Notify Customer Payment</h4>
            </div>
            
            <div class="modal-body">
                <h5 class="bold description">Do you want to notify "<span class="customerName"></span>" about his/her failed payment?</h5>

                <form action="../components/core/admin/booking/customer_booking/admin/notify_customer.php" id="notify_customer" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Notify Customer Modal -->
<div class="modal fade" id="sendNotifCustomerModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest">Notify Customer</h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to notify "<span class="customerName text-primary"></span>" about their booking to re-schedule due to an upcoming school event?</h5>

                <form action="../components/core/admin/booking/customer_booking/admin/notify_reschedule.php" id="notif_resched" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Notification button -->
                <button class="btn btn-primary btn-sm" form="notif_resched">Send Notification</button>
            </div>
        </div>
    </div>
</div>


<!-- Cancel Customer Booking Modal -->
<div class="modal fade" id="CustomerBookingCancel" tabindex="-1" role="dialog" aria-labelledby="Cancelledbooking" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Cancelledbooking"><b>Confirm Cancel Customer Booking</b></h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to cancel the booking of "<span class="customerName text-primary"></span>"?</h5>

                <form action="../components/core/admin/booking/customer_booking/admin/cancel_booking.php" id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">

                    <!-- Reason -->
                    <div class="form-group">
                        <label class="h6" for="reason">Reason</label>
                        <div class="mb-2">
                            <textarea type="text" name="message" class="form-control mt-2" placeholder="Please specify the reason for Cancellation." maxlength="200"></textarea>
                            <h6 class="text-primary mt-1" id='remainingC'></h6>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Customer Booking Modal -->
<div class="modal fade" id="CustomerDeleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deletebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deletebooking"><b>Confirm Delete Customer Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/admin/delete_booking.php" id="delete-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to delete the booking of "<span class="customerName text-primary"></span>"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm Button -->
                <button class="btn btn-danger btn-sm" form="delete-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Booking Schedule Modal -->
<div class="modal fade" id="editCustomerSched">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking Schedule</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer_booking/admin/edit_booking.php" class="form-horizontal" id="edit_schedule" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">

                    <div class="row">
                        <!-- Event Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                            </div>
                        </div>

                        <!-- Current Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Current Venue</label>
                                <input type="text" name="event_name" class="form-control" id="edit_venue" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- New Venue -->
                    <div class="mb-2">
                        <label class="h6" for="request_venue">Change Venue</label>
                        <select name="new_venue" class="form-select"style="width: 100%;" id="request_venue" required>
                            <option selected disabled value="">Choose Venue</option>
                            <?= displayVenueOptions($pdo) ?>
                        </select>
                    </div>

                    <div class="row">
                        <!-- Date started -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start Date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input name="date_started" type="date" id="date-start" class="form-control" data-td-target="#event_started" />
                                </div>
                            </div>
                        </div>
                        
                        <!-- Date ended -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-end">End Date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input  name="date_ended" type="date" id="date-end" class="form-control" data-td-target="#event_ended" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Start Time -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="start_time">Start Time</label>
                                <input type="time" name="start_time" id="start_time" class="form-control"/>
                            </div>
                        </div>

                        <!-- End Time -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="end_time">End Time</label>
                                <input type="time" name="end_time" id="end_time" class="form-control"/>
                            </div>
                        </div>      
                    </div>

                    <div class="row">
                        <!-- No of Days -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of Days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>
                        </div>

                        <!-- Duration /Hour -->
                        <div class="col"> 
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration Hour</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Venue Rate/Hour -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Venue Rate/Hour</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                            </div>
                        </div>

                        <!-- Total Price -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="total_price">Total Price</label>
                                <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="edit_schedule">Save Changes</button>
            </div>
        </div>
    </div>
</div>