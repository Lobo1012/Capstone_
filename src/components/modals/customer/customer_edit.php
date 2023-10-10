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
                    <input type="hidden" name="update_id" id="update_id">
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
                        <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter Phone Number">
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
<div class="modal fade" id="displayCustomer" tabindex="-1" role="dialog" aria-labelledby="DisplayCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DisplayCustomer"> Display Customer Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="display_id" id="display_id">
                    <!-- First name -->
                    <div class="form-group">
                        <label> First Name </label>
                        <input type="text" name="display_fname" id="display_fname" class="form-control" readonly>
                    </div>
                    <!-- Last name -->
                    <div class="form-group">
                        <label> Last Name </label>
                        <input type="text" name="display_lname" id="display_lname" class="form-control" readonly>
                    </div>
                    <!-- Email -->
                    <div class="form-group">
                        <label> Email </label>
                        <input type="text" name="display_email" id="display_email" class="form-control" readonly>
                    </div>
                    <!-- Phone Number -->
                    <div class="form-group">
                        <label> Contact Number </label>
                        <input type="text" name="display_contact" id="display_contact" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label> Role </label>
                        <input type="text" name="display_role" id="display_role" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label> Status </label>
                        <input type="text" name="display_status" id="display_status" class="form-control" readonly>
                    </div>
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>