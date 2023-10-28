<!-- Customr account delete -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCustomer"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteCustomer"><b>Delete Customer Account</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="delete-id" class="id" value="<?= $customer['customer_id'] ?>">
                    <input type="hidden" name="first-name" value="<?= $customer['first_name'] ?>">
                    <input type="hidden" name="last-name" value="<?= $customer['last_name'] ?>">
                    <input type="hidden" name="email" value="<?= $customer['email'] ?>">
                    <input type="hidden" name="phone" value="<?= $customer['phone'] ?>">
                    <input type="hidden" name="address" value="<?= $customer['address'] ?>">
                    <input type="hidden" name="password" value="<?= $customer['password'] ?>">
                    <input type="hidden" name="status" value="<?= $customer['status'] = 'inactive' ?>">
                    <input type="hidden" name="fees" value="<?= $customer['fees'] ?>">
                    <input type="hidden" name="balance" value="<?= $customer['balance'] ?>">
                    <input type="hidden" name="last-request" value="<?= $customer['last_request'] ?>">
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