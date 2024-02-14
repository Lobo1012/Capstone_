<!--Edit Office type -->
<div class="modal fade" id="editOfficemodal" tabindex="-1" role="dialog" aria-labelledby="editeventType" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editOfficeType"><b>Edit Office</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/office_type/office_edit.php" id="edit-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="dept-id" class="id">

                    <!-- Office -->
                    <div class="form-group">
                        <label class="h6" for="dept-name">Office</label>
                        <input type="text" name="office" id="dept-name" class="form-control">
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>