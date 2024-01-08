<!-- Customer login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Sign In</h3>
                <form action="../components/core/auth/customer/customer_login.php" id="login-form" method="post" autocomplete="on">
                    <!-- Email input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="email" class="form-control" name="login-email" id="email" required>
                    </div>

                    <!-- Password input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="login-password" id="password" required>
                    </div>

                    <!-- Checkbox Password -->
                    <div class="mt-2">
                        <input type="checkbox" class="show toggle-password" id="toggle-password" style="cursor:pointer">
                        <label class="h6" for="toggle-password">Show password</label>
                    </div>

                    <!-- Forgot password link -->
                    <div class="forgot" style="margin-top: 5px;">
                        <small><a href="../customer/find_account.php">Forgot password?</a></small>
                    </div>
                    
                    <!-- Login button -->
                    <div class="text-center mt-2 mb-2 h6">
                        <button class="btn btn-block btn-primary">Login</button>
                    </div>
                </form>

                <hr>
                <!-- Register link -->
                <h6 class="text-center small"><a href="../customer/resend_verification.php">Account not verified? </a></h6>

                <!-- Register link -->
                <h6 class="text-center small">Don't have an account? <a href="../customer/register.php">Register.</a></h6>
            </div>
        </div>
        
        <!-- Link to homepage -->
        <h6 class="text-center small mt-3">
            <a href="../../index.php"><i class="bi bi-arrow-left"></i> Back</a>
        </h6>
    </div>