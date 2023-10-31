<!-- Customer Login Content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h4 class="text-gray-900 mt-4"><strong>Sign</strong> In</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/customer/customer_login.php" id="login-form" method="post" autocomplete="on">
                <!-- Email Input -->
                <div class="mb-3">
                    <label class="h6" or="email">Email</label>
                    <input type="email" class="form-control" name="login-email" id="email">
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control" name="login-password" id="password">
                </div>

                <!-- Show Password Checkbox -->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show password</label>
                        </div>
                    </div>
                </div>

                <!-- Login Button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Login</button>
                </div>
            </form>

            <hr>

            <!-- Forgot Password Link -->
            <p class="text-center small">
                <a href="../customer/forgot-password.php">Forgot password?</a>
            </p>

            <!-- register Link -->
            <p class="text-center small">Don't have an Account? <a href="../customer/register.php">Register!</a></p>
        </div>
    </div>
</div>