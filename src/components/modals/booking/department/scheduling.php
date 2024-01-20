<!-- Booking Details Modal -->
<div class="modal fade" id="displayDepartmentBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking Details</b></h4>
            </div>

            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Number</dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Booked By</dt>
                    <dd id="display_departmentName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Department</dt>
                    <dd id="display_Dept" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Name</dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue</dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Start Date</dt>
                    <dd id="display_sdate" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">End Date</dt>
                    <dd id="display_edate" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Time</dt>
                    <dd id="display_time" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Duration (Hr/s)</dt>
                    <dd id="display_duration" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Booking Status</dt>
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

<!-- Cancel Booking Modal -->
<div class="modal fade" id="DeptBookingCancel" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest">Department Booking Cancellation</h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to cancel the booking of <span class="deptbooker text-primary"></span> from <span class="dept text-danger"></span> department?</h5>
                <form action="../components/core/admin/booking/department_booking/admin/cancel_booking.php" id="notify-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- Reason -->
                    <div class="form-group">
                        <label class="h6" for="reason">Reason</label>
                        <div class="mb-2">
                            <textarea type="text" name="reason" class="form-control mt-2" placeholder="Please specify the reason for Cancellation."></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm button -->
                <button class="btn btn-danger btn-sm" form="notify-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Cancel Booking Modal -->
<div class="modal fade" id="DepartmentDeleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deletebooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deletebooking"><b>Delete Department Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department_booking/admin/delete_booking.php" id="delete-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" class="id" >
                </form>

                <h5 class="bold description">Do you want to delete the booking of <span class="deptbooker text-primary"></span> from <span class="dept text-danger"></span> department?</h5>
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

<!-- Edit Booking Modal -->
<div class="modal fade" id="editDeptSched">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking Schedules</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department_booking/admin/edit_booking.php" class="form-horizontal" id="edit-booking" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" class="booker_id" name="department_id">

                    <div class="row">
                        <!-- Event Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="edit_eventName" readonly>
                            </div>
                        </div>

                        <!-- Current Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Current Venue</label>
                                <input type="text" name="current_venue" class="form-control" id="edit_venue" readonly>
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
                        <!-- Date Started -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start Date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="start_date" id="date-start" class="form-control" data-td-target="#event_started">
                                </div>
                            </div>
                        </div>

                        <!-- Date Ended -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="date-end">End Date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="end_date" id="date-end" class="form-control" data-td-target="#event_ended">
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

                        <div class="col"> 
                            <!-- Duration /Hour -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration Hour</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="edit-booking">Save Changes</button>
            </div>
        </div>
    </div>
</div>