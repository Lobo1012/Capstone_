
<!--Edit Event type -->
<div class="modal fade" id="editEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="editeventType" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editEvent_type"><b> Edit Event Type</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_edit.php" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="eventType_id" class="id">

                    <!-- Event type name -->
                    <div class="form-group">
                        <label> Event Type </label>
                            <input type="text" name="eventType" id="eventType" class="form-control">
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary btn-sm"> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Delete Event type-->
<div class="modal fade" id="deleteEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteEvent_type"><b> Delete Event Type</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_delete.php" id="eventType_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                    <h5 class="bold description"> Do you want to delete this Event type? </h5>
                </div>
            
                <div class="modal-footer">
                    <!-- Close button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Delete button -->
                    <button name="deleteeventType" class="btn btn-danger btn-sm" form="eventType_delete"> Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Add Event type -->
<div class="modal fade" id="addEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="AddeventType"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEvent_type"><b> Add Event Type</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_create.php" id="eventType_create" method="POST">
                    <!-- EventType name -->
                    <div class="form-group">
                        <label>Event Type </label>
                            <input type="text" name="eventType" id="eventType" class="form-control">
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-default btn-sm" data-dismiss="modal"> Close</button>
                        <!-- Create button -->
                        <button name="addeventType" class="btn btn-primary btn-sm" form="eventType_create"> Create</button>
                    </div>
                </form>               
            </div>
        </div>
    </div>

