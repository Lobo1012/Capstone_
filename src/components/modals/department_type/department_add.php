<!-- Add department type -->
<div class="modal fade" id="addDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="AddeventType"aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEvent_type"><b>Add Department</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department_type/department_create.php" id="dept_create" method="POST">
                    <!-- Department type input -->
                    <div class="form-group">
                        <label class="h6" for="department">Department</label>
                        <input type="text" name="department" id="department" class="form-control" required>
                    </div>
                </form>               
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="addeventType" class="btn btn-primary btn-sm" form="dept_create">Create</button>
            </div>
        </div>
    </div>
</div>