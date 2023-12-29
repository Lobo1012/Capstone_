<!-- Approver approval list Display -->
<div class="modal fade" id="displayDepartmentApproval">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b> Department Request Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Event Name: </dt>
                    <dd id="display_eventname" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Organization: </dt>
                    <dd id="display_organization" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Description: </dt>
                    <dd id="display_description" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Requested By: </dt>
                    <dd id="display_requestedby" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time Request: </dt>
                    <dd id="display_trequested" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time Approved: </dt>
                    <dd id="display_tapproved" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Time Rejected: </dt>
                    <dd id="display_trejected" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event Start: </dt>
                    <dd id="display_tstarted" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event End: </dt>
                    <dd id="display_tended" class="col-sm-9 font-weight-normal"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Approve department request -->
<div class="modal fade" id="DepartmentApproveModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b> Approve Request</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/admin/department_approval/approve_request.php"
                    id="approve-request-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="approve_id" class="id" >
                    <input type="hidden" name="department_id" id="user_id">
                </form>

                <h5 class="bold description">Do you want to approve this request?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="approve-request-form">Approve</button>
            </div>
        </div>
    </div>
</div>


<!-- Reject department request -->
<div class="modal fade" id="DepartmentDisapproveModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest"><b> Disapprove Request</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/admin/department_approval/reject_request.php"
                    id="reject-request-form" method="POST">
                    <h5 class="bold description">Do you want to reject this request?</h5>
                    <br>
                    <!-- Hidden Id -->
                    <input type="hidden" name="reject_id" class="id" >
                    <input type="hidden" name="department_id" id="deptReject_id">
                    <div class="form-group">
                        <label class="h6" for="message">Message</label>
                        <textarea type="text" name="message" class="form-control" id="message" required></textarea>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="reject-request-form">Disapprove</button>
            </div>
        </div>
    </div>
</div>

<!-- delete department request -->
<div class="modal fade" id="DeptDeleteRequestModal" tabindex="-1" role="dialog" aria-labelledby="DeleteRequest"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteRequest">Delete Request</h4>
            </div>
            <div class="modal-body">
                
                <form action="../components/core/admin/approval/admin/department_approval/delete_request.php"
                    id="delete-request-form" method="POST">
                    <h5 class="bold description">Do you want to delete this request?</h5>
                    <br>
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete_id" class="reqDelete" >
                    <input type="hidden" name="department_id" class="dept">
                </form>

            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-request-form">Delete</button>
            </div>
        </div>
    </div>
</div>