<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h3 class="text-gray-900 mt-4"><strong>Sign</strong> In</h3>
        </div>

        <div class="card-body rounded-lg">
            <form action="../components/core/auth/department/department_login.php" id="login-form" method="post" autocomplete="on">
                <!-- Email input -->
                <div class="mb-3">
                    <label class="h6" for="email">Email</label>
                    <input type="text" name="department-email" id="email" class="form-control">
                </div>

                <!-- Password input -->
                <div class="mb-3">
                    <label class="h6" for="password">Password</label>
                    <input type="password" name="department-password" id="password" class="form-control">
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
                
                <!-- Login button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Login</button>
                </div>
            </form>

            <hr>
            
            <!-- Forgot password link -->
            <h6 class="text-center small">
                <a href="../admin/forgot_pass.php">Forgot password?</a>
            </h6>
            <h6 class="text-center small">Don't have an account? <a href="../department/request_account.php">Request Department Account!</a></h6>
        </div>
    </div>
</div>