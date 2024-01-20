<!-- Cashier account delete -->
<div class="modal fade" id="deleteCashiermodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCashier"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteCashier"><b>Confirm Delete Cashier Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/cashier/cashier_delete.php" id="delete-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                </form>
                
                <h5 class="bold description">Are you sure you want to delete this account?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Delete Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete Account</button>
            </div>
        </div>
    </div>
</div>