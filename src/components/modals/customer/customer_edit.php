<!-- Customer account edit -->
<div class="modal fade" id="editCustomer" tabindex="-1" role="dialog" aria-labelledby="EditCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="EditCustomer">Edit Customer Account</h4>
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
                        <label for="fname">First Name</label>
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label for="lname">Last Name</label>
                        <input type="text" name="lname" id="lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" name="contact" id="phone" maxlength="11" class="form-control" placeholder="Enter Phone Number">
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" maxlength="11" class="form-control" placeholder="Enter Address">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="customer-edit">Update</button>
            </div>
        </div>
    </div>
</div>