<!-- Event-View -->
<div class="modal fade" id="modal-default">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Event Details</h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">Event name</dt>
                        <dd id="event-name" class="fw-bold fs-4"></dd>

                        <dt class="text-muted">Description</dt>
                        <dd id="description"></dd>

                        <dt class="text-muted">Venue</dt>
                        <dd id="venue"></dd>

                        <dt class="text-muted">Start</dt>
                        <dd id="start"></dd>

                        <dt class="text-muted">End</dt>
                        <dd id="end"></dd>
                    </dl>
                </div>
            </div>

            <!-- Close Button -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- Event-Edit -->
<div class="modal fade" id="edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Event</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="positions_edit.php">
                    <input type="hidden" class="id" name="id">

                    <!-- Event name -->
                    <div class="form-group">
                        <label for="edit_event" class="col-sm-3 control-label">Event Name</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" id="edit_eventname" name="eventname">
                    </div>
                </div>

                <!-- Description -->
                    <div class="form-group">
                        <label for="edit_description" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-12">
                        <textarea type="text" class="form-control" id="edit_desc" name="desc"></textarea>
                    </div>
                </div>
            </div>

                <!-- Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm" name="edit"> Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Event-Delete -->
<div class="modal fade" id="delete">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Delete $var?</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="../dist/js/schedule.js">
                    <input type="hidden" class="id" name="id">
                    <div class="text-center">
                        <h3 class="bold description"></h3>
                    </div>
                </div>

                <!-- Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger btn-sm" name="delete">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Event-Details -->
<div class="modal fade" id="details">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Full Details?</b></h4>
            </div>
            <div class="modal-body">
                <p id="desc"></p>
            </div>

            <!-- Close Button -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal"> Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Logout -->
<div class="modal fade" id="logout">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Logout?</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="../dist/js/schedule.js">
                    <input type="hidden" class="id" name="id">
                    <div class="text-center">
                        <h3 class="bold description"></h3>
                    </div>
                </div>

                <!-- Logout Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal"> Close</button>
                    <a class="btn btn-danger btn-sm" href="auth/logout.php">Logout</a>
                </form>
            </div>
        </div>
    </div>
</div>

<!--Request-->
<div class="modal fade" id="request">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request new</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="positions_edit.php">
                    <input type="hidden" class="id" name="id">

                    <!-- Organization -->
                    <div class="form-group">
                        <label for="organization" class="col-sm-3 control-label">Organization</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" id="edit_org" name="org">
                    </div>
                    </div>

                    <!-- Select Item -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label>Select venue</label>
                            <select data-placeholder="Choose venue" data-allow-clear="1">
                                <option></option> 
                                <option>Sports Court</option>
                                <option>Function hall</option>
                            </select>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="form-group">
                        <label for="purpose" class="col-sm-3 control-label">Purpose</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" id="edit_purpose" name="purpose"></input>
                    </div>
                </div>
            </div>

                <!--Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm" name="edit"> Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!--Book-->
<div class="modal fade" id="book">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book new</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="positions_edit.php">
                    <input type="hidden" class="id" name="id">

                    <!-- Event Name -->
                    <div class="form-group">
                        <label for="organization" class="col-sm-3 control-label">Event Name</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" id="edit_event" name="event">
                    </div>
                    </div>

                    <!-- Organization -->
                    <div class="form-group">
                        <label for="organization" class="col-sm-3 control-label">Organization</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" id="edit_organization" name="organization">
                    </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="organization" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-12">
                        <textarea type="text" class="form-control" id="edit_description" name="description"></textarea>
                    </div>
                    </div>

                    <!-- Selected Venue Based on Request Venue -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label>Select venue</label>
                            <select disabled data-placeholder="Sports Court" data-allow-clear="1">
                            </select>
                        </div>
                    </div>

                    <!-- Event Start -->
                    <div class="form-group">
                        <label for="Event Started" class="col-sm-3 control-label">Event Started</label>
                            <div class="col-sm-12">
                                <div class="input-group date" id="event_start" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" data-target="#event_start"/>
                                        <div class="input-group-append" data-target="#event_start" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="bi bi-calendar-event"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Event End -->
                    <div class="form-group">
                        <label for="Event Started" class="col-sm-3 control-label">Event Ended</label>
                            <div class="col-sm-12">
                                <div class="input-group date" id="event_end" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" data-target="#event_end"/>
                                        <div class="input-group-append" data-target="#event_end" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="bi bi-calendar-x"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm" name="edit"> Book</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Profile Modal -->
<div class="modal fade" id="update_profile">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Update?</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="../dist/js/schedule.js">
                    <input type="hidden" class="id" name="id">
                    <div class="text-center">
                        <h3 class="bold description"></h3>
                    </div>
                </div>

                <!-- Update Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal"> Close</button>
                    <a class="btn btn-primary btn-sm" href="">Update</a>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approve">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Approve?</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="">
                    <input type="hidden" class="id" name="id">
                    <div class="text-center">
                        <h3 class="bold description"></h3>
                    </div>
                </div>

                <!-- Update Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal"> Close</button>
                    <a class="btn btn-primary btn-sm" href="">submit</a>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Disapprove Modal -->
<div class="modal fade" id="disapprove">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Disapprove?</b></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="POST" action="">
                    <input type="hidden" class="id" name="id">
                    <div class="text-center">
                        <h3 class="bold description"></h3>
                    </div>
                </div>

                <!-- Update Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal"> Close</button>
                    <a class="btn btn-primary btn-sm" href="">submit</a>
                </form>
            </div>
        </div>
    </div>
</div>