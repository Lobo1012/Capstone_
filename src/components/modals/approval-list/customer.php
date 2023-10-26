<!-- Approver approval list Display -->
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
                        <dt class="text-muted">Time Approved</dt>
                        <dd id="display_tapproved"></dd>
                        <hr>
                        <dt class="text-muted">Time Rejected</dt>
                        <dd id="display_trejected"></dd>
                        <hr>
                        <dt class="text-muted">Approver</dt>
                        <dd id="display_approver"></dd>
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