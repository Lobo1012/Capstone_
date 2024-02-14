<!-- Delete Office Modal -->
<div class="modal fade" id="deleteOfficemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteOffice"><b>Delete Office</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/office_type/office_delete.php" id="office-delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete-id" class="id">
                </form>

                <h5 class="bold description">Do you want to delete this office?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Delete button -->
                <button name="deleteeventType" class="btn btn-danger btn-sm" form="office-delete">Delete</button>
            </div>
        </div>
    </div>
</div>