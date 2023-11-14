<!-- Approve department account request -->
<div class="modal fade" id="departmentApprovedModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b>Approve Request Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/approve_account.php" id="approve-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="approve-id" class="id" >
                </form>

                <h5 class="bold description">Do you want to approve this account?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="approve-request-form">Approve</button>
            </div>
        </div>
    </div>
</div>


<!-- Reject department account request -->
<div class="modal fade" id="departmentDisapprovedModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest"><b>Disapprove Request Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/reject_account.php" id="reject-request-form" method="POST">
                <h5 class="bold description">Do you want to reject this account?</h5>
                <!-- Hidden Id -->
                    <input type="hidden" name="reject-id" class="id" >
                    <div class="form-group">
                        <label class="h6" for="message">Message</label>
                        <textarea type="text" name="message" class="form-control" id="message" required></textarea>
                    </div>
                </form>

                
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="reject-request-form">Disapprove</button>
            </div>
        </div>
    </div>
</div>