<!-- Create Department Account Modal -->
<div class="modal fade" id="addDepartment" tabindex="-1" role="dialog" aria-labelledby="AddDepartment"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddDepartment"><b>Create Department Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/department/department_register.php" id="register-form" method="post" autocomplete="off">
                    <div class="row">
                        <!-- First Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" class="form-control" name="register-first-name" id="firstname" required>
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="register-last-name" id="lastname" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Phone Number -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone">Phone Number</label>
                                <input type="number" class="form-control" name="register-phone" placeholder="63 +" id="phone" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email" required>
                            </div>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="mb-2">
                        <label class="h6" for="department">Department</label>
                        <select name="register-dept_name" class="form-control" id="department" required>
                            <option selected disabled value="">None</option>
                            <?= displayDepartmentTypeOptions($pdo) ?>
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="register-password" id="password" required>
                    </div>

                    <!-- Re-enter Password-->
                    <div class="mb-2">
                        <label class="h6" for="reenter-password">Re-nter Password</label>
                        <input type="password" class="form-control password" name="reenter-password" id="reenter-password" required>
                    </div>

                    <!-- Checkbox Password -->
                    <div class="icheck-primary mt-3">
                        <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                        <label class="form-check-label" for="toggle-password">Show password</label>
                    </div>
                    
                    <!-- Create button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Create Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>