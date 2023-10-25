<!-- Customer account edit -->
<div class="modal fade" id="editCustomer" tabindex="-1" role="dialog" aria-labelledby="EditCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="EditCustomer">Edit Customer Data</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/customer/customer_edit.php" id="customer-edit" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- First name -->
                    <div class="form-group">
                        <label> First Name </label>
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label> Last Name </label>
                        <input type="text" name="lname" id="lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label> Email </label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label> Contact Number </label>
                        <input type="text" name="contact" id="phone" maxlength="11" class="form-control" placeholder="Enter Phone Number">
                    </div>
                </form>
            </div>

<<<<<<< Updated upstream
=======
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
                        <dt class="text-muted">Last Name</dt>
                        <dd id="display_lname"></dd>
                        <dt class="text-muted">Email</dt>
                        <dd id="display_email"></dd>
                        <dt class="text-muted">Contact Number</dt>
                        <dd id="display_contact"></dd>
                        <dt class="text-muted">Role</dt>
                        <dd id="display_role"></dd>
                        <dt class="text-muted">Status</dt>
                        <dd id="display_status"></dd>
                    </dl>
                </div>
            </div>
            
>>>>>>> Stashed changes
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="customer-edit">Update</button>
            </div>
        </div>
    </div>
</div>