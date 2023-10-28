<!-- Department account edit -->
<div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-labelledby="EditDepartment" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="EditDepartment"><b>Edit Department Account</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_edit.php" id="edit-form" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- First name -->
                    <div class="form-group">
                        <label for="fname">First Name </label>
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label for="lname">Last Name</label>
                        <input type="text" name="lname" id="lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="_email_">Email</label>
                        <input type="text" name="email" id="_email_" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="_phone_">Contact Number</label>
                        <input type="number" name="contact" id="_phone_" class="form-control" placeholder="Enter Phone Number">
                    </div>

                    <!-- Department Name -->
                    <div class="form-group">
                        <label for="_dept_name_">Department Name</label>
                        <input type="text" name="dept_name" id="_dept_name_" class="form-control" placeholder="Enter Department Name">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>