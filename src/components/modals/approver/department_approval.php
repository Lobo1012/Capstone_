<!-- Approve department request -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b> Approve Request</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/department_approval/approve_request.php" id="approve-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="approve_id" id="approve_id">
                </form>
                    
                <h5 class="text-bold">Do you want to approve this request?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-success btn-sm" form="approve-request-form">Approve</button>
            </div>
        </div>
    </div>
</div>

<!-- Reject customer request -->
<div class="modal fade" id="disapproveModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DisapproveRequest">Disapprove Request</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/reject_request.php" id="reject-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="reject_id" id="reject_id">
                </form>
                    
                <h4>Do you want to reject this request?</h4>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="reject-request-form">Reject</button>
            </div>
        </div>
    </div>
</div>