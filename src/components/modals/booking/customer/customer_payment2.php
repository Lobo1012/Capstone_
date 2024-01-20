<!-- Booking Details Modal -->
<div class="modal fade" id="displayCustomerBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking Details</b></h4>
            </div>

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

                    <dt class="col-sm-3">Event Start</dt>
                    <dd id="display_event_started" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event End</dt>
                    <dd id="display_event_ended" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Duration (Hr/s)</dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments</dt>
                    <dd id="display_equipments" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue Total</dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments Total</dt>
                    <dd id="display_equipmentTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Booking Status</dt>
                    <dd id="display_booking_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Status</dt>
                    <dd id="display_payment_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Type</dt>
                    <dd id="display_payment_type" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Total Amount</dt>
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

<!-- Paid Booking Modal -->
<div class="modal fade" id="CustomerPaidModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Confirm Paid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/paid_booking3.php" id="Paid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="paid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this booking as "Paid"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Paid Button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Mark as Paid</button>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Customer Booking Modal -->
<div class="modal fade" id="CustomerUnpaidModal" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Confirm Unpaid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unpaid_booking2.php" id="Unpaid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="unpaid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this booking as "Unpaid"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Unpaid Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Mark as Unpaid</button>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Booking Modal -->
<div class="modal fade" id="CustomerBookingCancel" tabindex="-1" role="dialog" aria-labelledby="Cancelledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Cancelledbooking"><b>Confirm Cancel Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/cancelled_booking.php" id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="cancelled_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this booking as "Cancelled"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Cancelled Button -->
                <button class="btn btn-danger btn-sm" form="Cancelled-booking-form">Mark as Cancelled</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Booking Modal -->
<div class="modal fade" id="CustomerDeleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deletebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deletebooking"><b>Confirm Delete Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/delete_booking.php" id="delete-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete_id" class="id" >
                    <input type="hidden" name="req_id" class="request_id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to Delete this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Delete Button -->
                <button class="btn btn-danger btn-sm" form="delete-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Scheduled Booking Modal-->
<div class="modal fade" id="customerSchedModal" tabindex="-1" role="dialog" aria-labelledby="Scheduledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Scheduledbooking"><b>Confirm Schedule Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/schedule_booking.php" id="Scheduled-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="schedule_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this booking as "Scheduled"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Schedulled Button -->
                <button class="btn btn-primary btn-sm" form="Scheduled-booking-form">Mark as Scheduled</button>
            </div>
        </div>
    </div>
</div>

<!-- Unschedule Booking Modal -->
<div class="modal fade" id="customerUnSchedModal" tabindex="-1" role="dialog" aria-labelledby="Unschedulebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unschedulebooking"><b>Confirm Unschedule Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unschedule_booking.php" id="Unschedule-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="unschedule_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this booking as "Unscheduled"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Unscheduled Button -->
                <button class="btn btn-danger btn-sm" form="Unschedule-booking-form">Mark as Unscheduled</button>
            </div>
        </div>
    </div>
</div>

<!-- Customer Edit Booking Modal -->
<div class="modal fade" id="editCustomerSched">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking Schedule</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/edit_booking.php" class="form-horizontal" id="editBooking" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Hidden Request ID -->
                    <input type="hidden" class="request_id" name="request_id">

                    <!-- Hidden Customer ID-->
                    <input type="hidden" name="customer_id" class="booker_id">

                    <!-- Hidden Equipment Total -->
                    <input type="hidden" name="equipment_price" class="edit_equipmentTotal">

                    <div class="row">
                        <!-- Event Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit_eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                            </div>
                        </div>

                        <!-- Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit_venue">Venue</label>
                                <input type="text" name="edit_venue" class="form-control" id="edit_venue" readonly>
                            </div>
                        </div>      
                    </div>

                    <!-- Date Started -->
                    <div class="form-group">
                        <label class="h6" for="edit_event_started">Event Start</label>
                        <div class="input-group" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input  name="event_started" type="datetime-local" id="edit_event_started" class="form-control" data-td-target="#event_started" required/>
                        </div>
                    </div>

                    <!-- Event Ended -->
                    <div class="form-group">
                        <label class="h6" for="edit_event_ended">Event End</label>
                        <div class="input-group" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input  name="event_ended" type="datetime-local" id="edit_event_ended" class="form-control" data-td-target="#event_ended" required/>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="editBooking">Save Changes</button>
            </div>
        </div>
    </div>
</div>