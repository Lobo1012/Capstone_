<!-- View Data -->
<div class="modal fade" id="displayDepartmentBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Number:</dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Booked By:</dt>
                    <dd id="display_departmentName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Department:</dt>
                    <dd id="display_Dept" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event name</dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue</dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Start date</dt>
                    <dd id="display_sdate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">End date</dt>
                    <dd id="display_edate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time</dt>
                    <dd id="display_time" class="col-sm-9 font-weight-normal"></dd>
                    <!--Event Duration -->
                    <dt class="col-sm-3">Event duration (Hr/s)</dt>
                    <dd id="display_duration" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Booking status</dt>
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

<!-- Scheduled Department booking-->
<div class="modal fade" id="DepartmentSchedModal" tabindex="-1" role="dialog" aria-labelledby="Scheduledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Scheduledbooking"><b>Schedule booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/schedule_booking.php"
                    id="Scheduled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="schedule_id" class="id" >
                    <input type="hidden" name="department_id" class="booker_id">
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

<!-- Unschedule Department booking-->
<div class="modal fade" id="DepartmentUnSchedModal" tabindex="-1" role="dialog" aria-labelledby="Unschedulebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unschedulebooking"><b>Unschedule booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/unschedule_booking.php"
                    id="Unschedule-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="unschedule_id" class="id" >
                    <input type="hidden" name="department_id" class="booker_id">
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

<!-- Cancelled Department booking-->
<div class="modal fade" id="DeptBookingCancel" tabindex="-1" role="dialog" aria-labelledby="Cancelledbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Cancelledbooking"><b>Cancel booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/cancelled_booking.php"
                    id="Cancelled-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="cancelled_id" class="id" >
                    <input type="hidden" name="department_id" class="booker_id">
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

<!-- Delete Department booking-->
<div class="modal fade" id="DepartmentDeleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deletebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deletebooking"><b>Delete booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/delete_booking.php"
                    id="delete-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete_id" class="id" >
                    <input type="hidden" name="req_id" class="request_id" >
                    <input type="hidden" name="department_id" class="booker_id">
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


<!-- department edit booking form -->
<div class="modal fade" id="editDeptSched">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit booking schedule</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/edit_booking.php" class="form-horizontal" id="editBooking" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">
                    <input type="hidden" class="request_id" name="request_id">
                    <input type="hidden" name="department_id" class="booker_id">

                    <!-- Event name input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit_eventName">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                            </div>
                        </div>

                        <!-- Organization input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="edit_venue">Venue</label>
                                <input type="text" name="edit_venue" class="form-control" id="edit_venue" readonly>
                            </div>
                        </div>      
                    </div>

                    <!-- Date started -->
                    <div class="form-group">
                        <label class="h6" for="edit_event_started">Event start</label>
                        <div class="input-group" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input  name="event_started" type="datetime-local" id="edit_event_started" class="form-control" data-td-target="#event_started" required/>
                        </div>
                    </div>

                    <!-- Event ended -->
                    <div class="form-group">
                        <label class="h6" for="edit_event_ended">Event end</label>
                        <div class="input-group" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input  name="event_ended" type="datetime-local" id="edit_event_ended" class="form-control" data-td-target="#event_ended" required/>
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

