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

<!-- Department account add -->
<div class="modal fade" id="addDepartment" tabindex="-1" role="dialog" aria-labelledby="AddDepartment" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddDepartment"> Register Department Account </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/department/department_register.php" id="register-form" method="post" autocomplete="on">
                    <div class="row">
                        <!-- First name -->
                        <div class="col">
                            <div class="mb-2">
                                <label for="firstname">Firstname</label>
                                <input type="text" class="form-control" name="register-first-name" id="firstname">
                            </div>
                        </div>
                        <!-- Last name -->
                        <div class="col">
                            <div class="mb-2">
                                <label for="lastname">Lastname</label>
                                <input type="text" class="form-control" name="register-last-name" id="lastname">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <!-- Contact -->
                            <div class="mb-2">
                                <label for="phone">Contact no.</label>
                                <input type="number" class="form-control" name="register-phone" id="phone">
                            </div>
                        </div>
                        <div class="col">
                            <!-- Email -->
                            <div class="mb-2">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email">
                            </div>
                        </div>
                    </div>
                    <!-- Department Name -->
                    <div class="mb-2">
                        <label for="dept_name">Department Name</label>
                        <input type="text" class="form-control" name="register-dept_name" id="dept_name">
                    </div>
                    <!-- Password -->
                    <div class="mb-2">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="register-password" id="password">
                    </div>
                    <!-- Show password -->
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icheck-primary">
                                <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                                <label for="toggle-password">Show password</label>
                            </div>
                        </div>
                    </div>
                    <!-- Register button -->
                    <div class="text-center mt-2 mb-3">
                        <button class="btn btn-block btn-primary">REGISTER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>