<!-- Approve department request -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b> Approve Request</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/department_approval/approve_request.php" id="approve-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="approve_id" class="approve_id" id="approve_id" >
                    <input type="hidden" name="department_id" id="user_id" >
                </form>
                    
                <h5 class="bold description">Do you want to approve this request?</h5>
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


<!-- Reject department request -->
<div class="modal fade" id="disapproveModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest"><b> Disapprove Request</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/department_approval/reject_request.php" id="reject-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="reject_id" class="reject_id" id="reject_id">
                </form>
                    
                <h5 class="bold description">Do you want to reject this request?</h5>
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


<!-- department Request list Display -->
<div class="modal fade" id="displayDepartmentApproval">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b> Department Request Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted h6">Event Name</dt>
                        <dd id="display_eventname" class="small"></dd>
                        <dt class="text-muted h6">Organization</dt>
                        <dd id="display_organization" class="small"></dd>
                        <dt class="text-muted h6">Venue</dt>
                        <dd id="display_venue" class="small"></dd>
                        <dt class="text-muted h6">Description</dt>
                        <dd id="display_description" class="small"></dd>
                        <dt class="text-muted h6">Requested By</dt>
                        <dd id="display_requestedby" class="small"></dd>
                        <dt class="text-muted h6">Time Requested</dt>
                        <dd id="display_trequested" class="small"></dd>
                        <dt class="text-muted h6">Event Start</dt>
                        <dd id="display_tstarted" class="small"></dd>
                        <dt class="text-muted h6">Event End</dt>
                        <dd id="display_tended" class="small"></dd>        
                    </dl>
                </div>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>