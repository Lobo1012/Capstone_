<!-- Approve customer request -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ApproveRequest"><b> Approve Request</b></h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/approve_request.php" id="approve-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="text" name="approve_id" class="approve_id" id="approve_id" >
                </form>
                    
                <p>Do you want to approve this request?</p>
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
<!-- Customer Request list Display -->
<div class="modal fade" id="displayCustomerApproval">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b> Customer Request Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">Event Name</dt>
                        <dd id="display_eventname" class="fw-bold fs-4"></dd>
                        <hr>
                        <dt class="text-muted">Organization</dt>
                        <dd id="display_organization" class="fw-bold fs-4"></dd>
                        <hr>
                        <dt class="text-muted">Venue</dt>
                        <dd id="display_venue"></dd>
                        <hr>
                        <dt class="text-muted">Description</dt>
                        <dd id="display_description"></dd>
                        <hr>
                        <dt class="text-muted">Requested By</dt>
                        <dd id="display_requestedby"></dd>
                        <hr>
                        <dt class="text-muted">Time Requested</dt>
                        <dd id="display_trequested"></dd>
                        <hr>
                        <dt class="text-muted">Event Start</dt>
                        <dd id="display_tstarted"></dd>
                        <hr>
                        <dt class="text-muted">Event End</dt>
                        <dd id="display_tended"></dd>
                        
                        
                        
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