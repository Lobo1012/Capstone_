<!-- Register content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Request Account</h3>
                <form action="../components/core/auth/department/request_account.php" id="form" method="post" autocomplete="on">
                    <div class="row">
                        <!-- First name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" class="form-control" name="request-firstname" id="firstname">
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="request-lastname" id="lastname">
                            </div>
                        </div>
                    </div>

                    <!-- Contact input-->
                    <div class="mb-2">
                        <label class="h6" for="phone">Contact Number</label>
                            <input type="number" class="form-control" name="request-phone" id="phone">
                        </div>

                    <!-- Email input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                            <input type="email" class="form-control" name="request-email" id="email">
                        </div>

                    <!-- Select Department -->
                    <div class="mb-2">
                        <label class="h6" for="department">Department</label>
                            <select name="request-department" class="form-select select2" style="width: 100%;" id="department" required>
                                <option value="">None</option>
                                <?= displayDepartmentTypeOptions($pdo) ?>
                            </select>
                        </div>

                    <!-- Password input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control" name="request-password" id="password">
                    </div>

                    <!-- Show password checkbox -->
                    <div class="d-flex justify-content-between">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show password</label>
                        </div>
                    </div>

                    <!-- Register button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Request</button>
                    </div>
                </form>

                <hr>
                
                <!-- Link to login -->
                <h6 class="text-center small">Already have an account? <a href="../department/index.php">Login.</a></h6>
            </div>
        </div>
    </div>