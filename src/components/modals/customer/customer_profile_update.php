<!--Confirm Profile Update Modal -->
<div class="modal fade" id="customer-confirm-update-modal" tabindex="-1" role="dialog" aria-labelledby="customer-profile-update"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="customer-profile-update"><b>Confirm Profile Update</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_profile_update.php" id="update_form" method="POST">
                    <input type="hidden" name="customer_id" class="id" value="<?= htmlspecialchars($_SESSION['customer_id']) ?>">

                    <input type="hidden" name="first-name" value="<?= htmlspecialchars($first_name) ?>">

                    <input type="hidden" name="last-name" value="<?= htmlspecialchars($last_name) ?>">

                    <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

                    <input type="hidden" name="phone" value="<?= htmlspecialchars($phone) ?>">

                    <input type="hidden" name="address" value="<?= htmlspecialchars($address) ?>">

                    <input type="hidden" name="old-password" value="<?= htmlspecialchars($old_password) ?>">
                    
                    <input type="hidden" name="new-password" value="<?= htmlspecialchars($new_password )?>">
                </form>
                    
                <h5 class="bold description">Do you want to update your profile?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                <!-- Save Button -->
                <button class="btn btn-primary btn-sm" form="update_form">Save Changes</button>
            </div>
        </div>
    </div>
</div>