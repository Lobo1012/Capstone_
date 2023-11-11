<!-- Delete Event type-->
<div class="modal fade" id="deleteDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteEvent_type"><b>Delete Department</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/eventTypes/eventTypes_delete.php" id="eventType_delete" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete_id" class="id">
                </form>

                <h5 class="bold description">Do you want to delete this Department?</h5>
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