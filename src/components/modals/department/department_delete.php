<!-- Department account delete -->
<div class="modal fade" id="deleteDeptmodal" tabindex="-1" role="dialog" aria-labelledby="DeleteDepartment"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteDepartment">Delete Department Account</h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="delete-id" class="id">
                </form>
                    
                <h5 class="bold description">Are you sure you want to delete <span id="display_fname_"></span> <span id="display_lname_"></span>?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete</button>
            </div>
        </div>
    </div>
</div>