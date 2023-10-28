<!-- Approver account delete -->
<div class="modal fade" id="admin-delete-confirm-modal" tabindex="-1" role="dialog" aria-labelledby="admin-delete-confirm"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-delete-confirm"><b>Delete Admin Account</span></span></b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/admin/admin_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="delete-id" class="id" value="<?= htmlspecialchars($admin['admin_id']) ?>">
                    <input type="hidden" name="username" value="<?= htmlspecialchars($admin['username']) ?>">
                    <input type="hidden" name="email" value="<?= htmlspecialchars($admin['email']) ?>">
                    <input type="hidden" name="phone" value="<?= htmlspecialchars($admin['phone']) ?>">
                    <input type="hidden" name="password" value="<?= htmlspecialchars($admin['password']) ?>">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($admin['status'] = 'inactive') ?>">
                </form>
                
                <h5 class="bold description">Are you sure you want to delete <span id="display_username_"></span>?</h5>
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