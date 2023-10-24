<!-- Add Event type -->
<div class="modal fade" id="addEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="AddeventType"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEvent_type"><b>Add Event Type</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_create.php" id="eventType_create" method="POST">
                    <!-- EventType name -->
                    <div class="form-group">
                        <label>Event Type</label>
                        <input type="text" name="eventType" id="eventType" class="form-control">
                    </div>
                </form>               
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="addeventType" class="btn btn-primary btn-sm" form="eventType_create">Create</button>
            </div>
        </div>
    </div>
</div>