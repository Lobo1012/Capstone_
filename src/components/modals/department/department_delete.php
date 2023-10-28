<!-- Department account delete -->
<div class="modal fade" id="deleteDeptmodal" tabindex="-1" role="dialog" aria-labelledby="DeleteDepartment"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteDepartment">Delete Department Account</h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_delete.php" id="delete-form" method="POST">
                    <!-- Hidden inputs -->
                    <input type="hidden" name="delete-id" class="id" value="<?= $department['department_id'] ?>">
                    <input type="hidden" name="first-name" value="<?= $department['first_name'] ?>">
                    <input type="hidden" name="last-name" value="<?= $department['last_name'] ?>">
                    <input type="hidden" name="email" value="<?= $department['email'] ?>">
                    <input type="hidden" name="phone" value="<?= $department['phone'] ?>">
                    <input type="hidden" name="password" value="<?= $department['password'] ?>">
                    <input type="hidden" name="department-name" value="<?= $department['department_name'] ?>">
                    <input type="hidden" name="status" value="<?= $department['status'] = 'inactive' ?>">
                    <input type="hidden" name="last-request" value="<?= $department['last_request'] ?>">
                    
                    <h5 class="bold description">Are you sure you want to delete <span id="display_fname_"></span><span id="display_lname_"></span>?</h5>
                </form>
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