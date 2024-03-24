<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Department Login</h3>
                <form action="../components/core/auth/department/department_login.php" id="evsu-form" method="post" autocomplete="on">
                    <!-- Email input -->
                    <div class="input-control mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="text" name="department-email" id="evsu_email" class="form-control">
                        <div class="error"></div>
                    </div>

                    <!-- Password input -->
                    <div class="input-control mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="department-password" id="evsu_password">
                        <div class="error"></div>
                    </div>
                    
                    <!-- Checkbox Password -->
                    <div class="icheck-primary mt-3">
                        <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                        <label class="form-check-label" for="toggle-password">Show password</label>
                    </div>

                    <!-- Forgot password link -->
                    <div class="forgot mt-2" style="margin-top: 5px;">
                        <small><a href="../department/find_account.php">Forgot password?</a></small>
                    </div>
                    
                    <!-- Login button -->
                    <div class="text-center mt-2 mb-2 h6">
                        <button type="submit" class="btn btn-block btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>