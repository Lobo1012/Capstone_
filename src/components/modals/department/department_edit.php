<!-- Department account edit -->
<div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="EditCustomer" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditDepartment"> Edit Department Data </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_edit.php" id="department_edit" method="POST">
                    <!-- Hidden ID -->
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

                    <!-- Phone -->
                    <div class="form-group">
                        <label> Phone Number </label>
                        <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter Phone Number">
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary" form="department_edit">Update Data</button>
            </div>
        </div>
    </div>
</div>