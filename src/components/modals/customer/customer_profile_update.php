<!-- Approver account delete -->
<div class="modal fade" id="customer-confirm-update-modal" tabindex="-1" role="dialog" aria-labelledby="DeleteApprover"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteApprover"><b>Confirm Profile Update</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approvers/approver_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="delete_id" class="id" value="<?= $approver['approver_id'] ?>">
                    <input type="hidden" name="first-name" value="<?= $approver['first_name'] ?>">
                    <input type="hidden" name="last-name" value="<?= $approver['last_name'] ?>">
                    <input type="hidden" name="email" value="<?= $approver['email'] ?>">
                    <input type="hidden" name="phone" value="<?= $approver['phone'] ?>">
                    <input type="hidden" name="password" value="<?= $approver['password'] ?>">
                    <input type="hidden" name="status" value="<?= $approver['status'] = 'inactive' ?>">
                </form>
                    
                <h5 class="bold description">Do you want to update your profile?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="delete-form">Update</button>
            </div>
        </div>
    </div>
</div>