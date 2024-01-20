<!-- Edit Department Account Modal -->
<div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-labelledby="EditDepartment" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="EditDepartment"><b>Edit Department Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_edit.php" id="edit-form" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- First name -->
                    <div class="form-group">
                        <label class="h6" for="fname">First Name </label>
                        <input type="text" name="fname" id="fname" class="form-control">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label class="h6" for="lname">Last Name</label>
                        <input type="text" name="lname" id="lname" class="form-control">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="h6" for="_email_">Email</label>
                        <input type="text" name="email" id="_email_" class="form-control">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label class="h6" for="_phone_">Phone Number</label>
                        <input type="number" name="contact" id="_phone_" class="form-control">
                    </div>

                    <!-- Department Name -->
                    <div class="form-group">
                        <label class="h6" for="_dept_name_">Department Name</label>
                        <input type="text" name="dept_name" id="_dept_name_" class="form-control">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>