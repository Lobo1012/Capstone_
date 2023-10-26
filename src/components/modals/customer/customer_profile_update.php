<!-- Customr update confirmation -->
<div class="modal fade" id="profileUpdateModal" tabindex="-1" role="dialog" aria-labelledby="profile-update-modal"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="profile-update-modal"><b>Confirm Profile Update</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_profile_update.php" id="delete-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" class="id">
                </form>
                    
                <h5 class="bold description">Do you want to update your profile?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Update</button>
            </div>
        </div>
    </div>
</div>