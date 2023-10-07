<!-- Customer booking form -->
<div class="modal fade" id="book">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book new</b></h4>
            </div>
            <div class="modal-body">
                <form action="../components/core/admin/booking/booking_create.php" class="form-horizontal" id="book-form" method="post" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id" value="">
                    <!-- Event Name -->
                    <div class="form-group">
                        <label for="event" class="col-sm-3 control-label">Event Name</label>
                        <div class="col-sm-12">
                            <input type="text" name="event" class="form-control" id="event">
                        </div>
                    </div>
                    <!-- Organization -->
                    <div class="form-group">
                        <label for="organization" class="col-sm-3 control-label">Organization</label>
                        <div class="col-sm-12">
                            <input type="text" name="organization" class="form-control" id="organization">
                        </div>
                    </div>
                    <!-- Description -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label for="description" class="col-sm-3 control-label">Description</label>
                            <textarea type="text" name="description" class="form-control" id="description"></textarea>
                        </div>
                    </div>
                    <!-- Selected Venue Based on Request Venue -->
                    <div class="form-group">
                        <label for="venue" class="col-sm-3 control-label">Select Venue</label>
                        <div class="col-sm-12">
                            <select name="venue" class="form-select" id="venue">
                                <option value="">None</option>
                                <?php
                                    function fetchVenueResult($pdo) {
                                        foreach (displayVenueNames($pdo) as $venue) {
                                            echo "<option value=\"" . ucfirst($venue['venue_name']) . "\">" . ucfirst($venue['venue_name']) . "</option>";
                                        }
                                    }

                                    fetchVenueResult($pdo);
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- Event Start -->
                    <div class="form-group">
                        <label for="event_started" class="col-sm-3 control-label">Event Started</label>
                        <div class="col-sm-12">
                            <div class="input-group date" id="event_start" data-target-input="nearest">
                                <input type="datetime-local" name="event_started" class="form-control datetimepicker-input" id="event_started" data-target="#event_start"/>

                                <!-- it will not work if the input type is text.  -->
                                <!-- <div class="input-group-append" data-target="#event_start" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="bi bi-calendar-event"></i></div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- Event End -->
                    <div class="form-group">
                        <label for="event_ended" class="col-sm-3 control-label">Event Ended</label>
                        <div class="col-sm-12">
                            <div class="input-group date" id="event_end" data-target-input="nearest">
                                <input type="datetime-local" name="event_ended" class="form-control datetimepicker-input" id="event_ended" data-target="#event_end"/>

                                <!-- it will not work if the input type is text.  -->
                                <!-- <div class="input-group-append" data-target="#event_end" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="bi bi-calendar-x"></i></div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                 <!-- Book button -->
                <button class="btn btn-primary btn-sm" form="book-form">Book</button>
            </div>
        </div>
    </div>
</div>