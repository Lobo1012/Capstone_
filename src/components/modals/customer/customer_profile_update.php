<!-- Approver account delete -->
<div class="modal fade" id="customer-confirm-update-modal" tabindex="-1" role="dialog" aria-labelledby="customer-profile-update"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="customer-profile-update"><b>Confirm Profile Update</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_profile_update.php" id="update_form" method="POST">
                    <input type="hidden" name="customer_id" class="id" value="<?= $_SESSION['customer_id'] ?>">
                    <input type="hidden" name="first-name" value="<?= $first_name ?>">
                    <input type="hidden" name="last-name" value="<?= $last_name ?>">
                    <input type="hidden" name="email" value="<?= $email ?>">
                    <input type="hidden" name="phone" value="<?= $phone ?>">
                    <input type="hidden" name="address" value="<?= $address ?>">
                    <input type="hidden" name="old-password" value="<?= $old_password ?>">
                    <input type="hidden" name="new-password" value="<?= $new_password ?>">
                </form>
                    
                <h5 class="bold description">Do you want to update your profile?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="update_form">Update</button>
            </div>
        </div>
    </div>
</div>