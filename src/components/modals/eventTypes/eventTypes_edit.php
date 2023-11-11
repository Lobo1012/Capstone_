<!--Edit Event type -->
<div class="modal fade" id="editEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="editeventType" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editEvent_type"><b>Edit Event Type</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_edit.php" id="edit-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="eventType_id" class="id">

                    <!-- Event type input -->
                    <div class="form-group">
                        <label class="h6" for="event_type">Event Type</label>
                        <input type="text" name="eventType" id="event_type" class="form-control">
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>