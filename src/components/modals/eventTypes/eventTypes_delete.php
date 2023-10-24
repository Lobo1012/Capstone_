<!-- Delete Event type-->
<div class="modal fade" id="deleteEvent_typemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteEvent_type"><b>Delete Event Type</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_delete.php" id="eventType_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                </form>

                <h5 class="bold description"> Do you want to delete this Event type? </h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Delete button -->
                <button name="deleteeventType" class="btn btn-danger btn-sm" form="eventType_delete">Delete</button>
            </div>
        </div>
    </div>
</div>