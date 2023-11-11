<!-- Department account register -->
<div class="modal fade" id="addDepartment" tabindex="-1" role="dialog" aria-labelledby="AddDepartment"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddDepartment"><b>Add Department Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/department/department_register.php" id="register-form" method="post" autocomplete="off">
                    <div class="row">
                        <!-- First name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">Firstname</label>
                                <input type="text" class="form-control" name="register-first-name" id="firstname" required>
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Lastname</label>
                                <input type="text" class="form-control" name="register-last-name" id="lastname" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Phone Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone">Contact Number</label>
                                <input type="number" class="form-control" name="register-phone" id="phone" required>
                            </div>
                        </div>

                        <!-- Email input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email" required>
                            </div>
                        </div>
                    </div>

                    <!-- Department Name input -->
                    <div class="mb-2">
                        <label class="h6" for="dept_name">Department Name</label>
                        <input type="text" class="form-control" name="register-dept_name" id="dept_name" required>
                    </div>

                    <!-- EVSU department Select -->
                    <!-- <div class="mb-2">
                        <label class="h6" for="dept_name">Department</label>
                        <select name="register-dept_name" class="form-select" id="dept_name">
                            <option value="">None</option>
                            <?= null //displayDeptNameOptions($pdo) ?>
                        </select>
                    </div> -->

                    <!-- Password input-->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control" name="register-password" id="password" required>
                    </div>
                    
                    <!-- Show password input -->
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icheck-primary">
                                <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                                <label class="h6" for="toggle-password">Show password</label>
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