<div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="EditCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditCustomer"> Edit Customer Data </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/customer/customer_edit.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="update_id" id="update_id">

                    <div class="form-group">
                        <label> First Name </label>
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <div class="form-group">
                        <label> Last Name </label>
                        <input type="text" name="lname" id="lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <div class="form-group">
                        <label> Email </label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <div class="form-group">
                        <label> Phone Number </label>
                        <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter Phone Number">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>