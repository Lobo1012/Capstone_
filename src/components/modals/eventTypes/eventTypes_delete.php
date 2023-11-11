<!-- Delete Event type-->
<div class="modal fade" id="deleteEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteEvent_type"><b>Delete Event Type</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_delete.php" id="eventType_delete" method="POST">
                    <input type="hidden" name="delete_id" class="id">
                </form>
                <h5 class="bold description">Are you sure you want to delete this event type?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes button -->
                <button name="deleteeventType" class="btn btn-danger btn-sm" form="eventType_delete">Delete</button>
            </div>
        </div>
    </div>
</div>