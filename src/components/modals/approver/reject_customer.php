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
                    <input type="text" name="reject_id" class="reject_id" id="reject_id">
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