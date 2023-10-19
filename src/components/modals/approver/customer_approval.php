<!-- Customr account delete -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ApproveRequest"> Approve Request </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/customer/customer_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" id="delete_id">
                    
                    <h4> Do you want to approve this request? </h4>
                </div>
                
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Yes Button -->
                    <button class="btn btn-success btn-sm"> Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Disapproved request -->
<div class="modal fade" id="disapproveModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DisapproveRequest"> Disapprove Request </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/customer/customer_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" id="delete_id">
                    
                    <h4> Do you want to reject this request? </h4>
                </div>
                
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Yes Button -->
                    <button class="btn btn-danger btn-sm"> Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>