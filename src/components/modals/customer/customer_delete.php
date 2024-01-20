<!-- Customr account delete -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCustomer"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteCustomer"><b>Confirm Delete Customer Account</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_delete.php" id="delete-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete-id" class="id">
                </form>
                <h5 class="bold description">Are you sure you want to delete this account?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete Account</button>
            </div>
        </div>
    </div>
</div>