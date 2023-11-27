<!-- Customer login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h3 class="text-gray-900 mt-4">Sign In</h3>
        </div>

        <div class="card-body rounded-lg">
            <form action="../components/core/auth/customer/customer_login.php" id="login-form" method="post" autocomplete="on">
                <!-- Email input -->
                <div class="mb-2">
                    <label class="h6" for="email">Email</label>
                    <input type="email" class="form-control" name="login-email" id="email" required>
                </div>

                <!-- Password input -->
                <div class="mb-2">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control" name="login-password" id="password" required>
                </div>

                <!-- Show password checkbox -->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show password</label>
                        </div>
                    </div>
                </div>

                <!-- Login button -->
                <div class="text-center mt-2 mb-2 h6">
                    <button class="btn btn-block btn-primary">Login</button>
                </div>
            </form>

            <hr>

            <!-- forgot password link -->
            <h6 class="text-center small">
                <a href="../customer/find_account.php">Forgot password?</a>
            </h6>

            <!-- Register link -->
            <h6 class="text-center small"><a href="../customer/resend_verification.php">Account not verified? </a></h6>

            <!-- Register link -->
            <h6 class="text-center small">Don't have an account? <a href="../customer/register.php">Register.</a></h6>
        </div>
    </div>
</div>