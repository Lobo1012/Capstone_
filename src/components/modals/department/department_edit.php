<!-- Department account edit -->
<div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-labelledby="EditDepartment" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditDepartment"> Edit Department Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_edit.php" method="POST">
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
                        <input type="text" name="contact" id="contact" class="form-control" maxlength="11" placeholder="Enter Phone Number">
                    </div>

                    <!-- Department Name -->
                    <div class="form-group">
                        <label> Department Name </label>
                            <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Enter Department Name">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-default btn-sm" data-dismiss="modal"> Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary btn-sm"> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Department account Display -->
<div class="modal fade" id="displayDepartment">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Display Department Data </h4>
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
                        <dt class="text-muted">Department Name</dt>
                        <dd id="display_deptname"></dd>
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
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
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
                                <label for="phone">Contact Number</label>
                                <input type="number" class="form-control" name="register-phone" id="phone" maxlength="11">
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
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>