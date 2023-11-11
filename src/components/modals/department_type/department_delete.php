<!-- Delete Event type-->
<<<<<<< Updated upstream
<div class="modal fade" id="deleteDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="DeleteeventType" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
=======
<div class="modal fade" id="deleteDepartmentmodal" tabindex="-1" role="dialog" aria-labelledby="deleteDepartment" aria-hidden="true">
    <div class="modal-dialog" role="document">
>>>>>>> Stashed changes
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteDepartment"><b>Delete Department</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department_type/department_delete.php" id="department-delete" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete-id" class="id">
                </form>

                <h5 class="bold description">Do you want to delete this department?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Delete button -->
                <button name="deleteeventType" class="btn btn-danger btn-sm" form="department-delete">Delete</button>
            </div>
        </div>
    </div>
</div>