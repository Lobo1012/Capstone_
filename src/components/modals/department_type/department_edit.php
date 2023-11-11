<!--Edit Event type -->
<<<<<<< Updated upstream
<div class="modal fade" id="editDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="editeventType" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
=======
<div class="modal fade" id="editDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="editDepartmentType" aria-hidden="true">
    <div class="modal-dialog" role="document">
>>>>>>> Stashed changes
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editDepartmentType"><b>Edit Department</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department_type/department_edit.php" id="edit-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="dept-id" class="id">

                    <!-- Department type input -->
                    <div class="form-group">
                        <label class="h6" for="dept-name">Department</label>
                        <input type="text" name="department" id="dept-name" class="form-control">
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