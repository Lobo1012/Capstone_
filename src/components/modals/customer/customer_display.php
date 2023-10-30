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
                        <dt class="text-muted h6">First Name</dt>
                        <dd id="display_fname" class="small"></dd>
                        <dt class="text-muted h6">Last Name</dt>
                        <dd id="display_lname" class="small"></dd>
                        <dt class="text-muted h6">Email</dt>
                        <dd id="display_email" class="small"></dd>
                        <dt class="text-muted h6">Contact Number</dt>
                        <dd id="display_contact" class="small"></dd>
                        <dt class="text-muted h6">Address</dt>
                        <dd id="display_address" class="small"></dd>
                        <dt class="text-muted h6">Role</dt>
                        <dd id="display_role" class="small"></dd>
                        <dt class="text-muted h6">Status</dt>
                        <dd id="display_status" class="small"></dd>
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