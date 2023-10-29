<!-- Customer account Display -->
<div class="modal fade" id="displayCustomer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Customer Account Details</h4>
            </div>
            
            <div class="modal-body text-center">
                <img class="img-fluid mt-3 rounded-sm" src="../assets/image/profile.jpg" width="150px" height="150px">
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">First Name</dt>
                        <dd id="display_fname" class="fw-bold fs-4"></dd>
                        <dt class="text-muted">Last Name</dt>
                        <dd id="display_lname"></dd>
                        <dt class="text-muted">Email</dt>
                        <dd id="display_email"></dd>
                        <dt class="text-muted">Contact Number</dt>
                        <dd id="display_contact"></dd>
                        <dt class="text-muted">Address</dt>
                        <dd id="display_address"></dd>
                        <dt class="text-muted">Role</dt>
                        <dd id="display_role"></dd>
                        <dt class="text-muted">Status</dt>
                        <dd id="display_status"></dd>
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