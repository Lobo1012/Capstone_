<!-- Approver Login Content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h4 class="text-gray-900 mt-4"><strong>Sign</strong> In.</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/approver/approver_login.php" id="login-form" method="post" autocomplete="on">
                <!-- Username Input -->
                <div class="mb-3">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" name="login-username" id="username">
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="login-password" id="password">
                </div>

                <!-- Show Password Checkbox -->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label for="toggle-password">Show password</label>
                        </div>
                    </div>
                </div>

                <!-- Login Button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">LOGIN</button>
                </div>
            </form>
            
            <hr>

            <!-- Forgot Password Link -->
            <p class="text-center">
                <a href="../approver/forgot-password.php">Forgot password?</a>
            </p>

             <!-- register Link -->
             <p class="text-center">Don't have an Account? <a href="../approver/register.php">Register!</a></p>
        </div>
    </div>
</div>