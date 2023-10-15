<!-- Customer account edit -->
<div class="modal fade" id="editCustomer" tabindex="-1" role="dialog" aria-labelledby="EditCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditCustomer"> Edit Customer Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_edit.php" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="id" id="editCustomer_id">

                    <!-- First name -->
                    <div class="form-group">
                        <label> First Name </label>
                        <input type="text" name="fname" id="editCustomer_fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label> Last Name </label>
                        <input type="text" name="lname" id="editCustomer_lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label> Email </label>
                        <input type="text" name="email" id="editCustomer_email" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label> Contact Number </label>
                        <input type="text" name="contact" id="editCustomer_contact" class="form-control" placeholder="Enter Phone Number">
                    </div>

                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Customer account Display -->
<div class="modal fade" id="displayCustomer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Display Customer Data </h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">First Name</dt>
                        <dd id="display_fname" class="fw-bold fs-4"></dd>
                        <hr>
                        <dt class="text-muted">Last Name</dt>
                        <dd id="display_lname"></dd>
                        <hr>
                        <dt class="text-muted">Email</dt>
                        <dd id="display_email"></dd>
                        <hr>
                        <dt class="text-muted">Contact Number</dt>
                        <dd id="display_contact"></dd>
                        <hr>
                        <dt class="text-muted">Role</dt>
                        <dd id="display_role"></dd>
                        <hr>
                        <dt class="text-muted">Status</dt>
                        <dd id="display_status"></dd>
                    </dl>
                </div>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>