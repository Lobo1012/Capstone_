<!-- Department account register -->
<div class="modal fade" id="addDepartment" tabindex="-1" role="dialog" aria-labelledby="AddDepartment"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddDepartment"><b>Add department account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/department/department_register.php" id="register-form" method="post" autocomplete="off">
                    <div class="row">
                        <!-- First name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First name</label>
                                <input type="text" class="form-control" name="register-first-name" id="firstname" required>
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last name</label>
                                <input type="text" class="form-control" name="register-last-name" id="lastname" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Phone Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone">Contact number</label>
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

                    <!-- Select Department -->
                    <div class="mb-2">
                        <label class="h6" for="department">Department</label>
                        <select name="register-dept_name" class="form-control" id="department" required>
                            <option selected disabled value="">None</option>
                            <?= displayDepartmentTypeOptions($pdo) ?>
                        </select>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="register-password" id="password" required>
                    </div>

                    <!-- Re-enter Password Input -->
                    <div class="mb-2">
                        <label class="h6" for="reenter-password">Re-enter password</label>
                        <input type="password" class="form-control password" name="reenter-password" id="reenter-password" required>
                    </div>

                    <!-- Checkbox Password -->
                    <div class="icheck-primary mt-3">
                        <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                        <label class="form-check-label" for="toggle-password">Show password</label>
                    </div>
                    

                    <!-- Register button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>