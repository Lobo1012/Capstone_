<!-- Customr account delete -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCustomer"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteCustomer"><b> Delete Customer Data</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/customer/customer_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                    
                    <h5 class="bold description"> Do you want to delete this data? </h5>
                </div>
                
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Yes Button -->
                    <button class="btn btn-danger btn-sm"> Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>