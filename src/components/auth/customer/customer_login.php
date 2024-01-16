<!-- Customer login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Sign In</h3>
            
            <form action="../components/core/auth/customer/customer_login.php" id="login-form" method="post" autocomplete="on">
                <!-- Email input -->
                <div class="input-control mb-2">
                    <label class="h6" for="email">Email</label>
                    <input type="email" class="form-control" name="login-email" id="email">
                    <div class="error"></div>
                </div>

                <!-- Password input -->
                <div class="input-control mb-2">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control password" name="login-password" id="password">
                    <div class="error"></div>
                </div>

                <!-- Checkbox Password -->
                <div class="icheck-primary mt-3">
                    <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                    <label class="form-check-label" for="toggle-password">Show password</label>
                </div>

                <!-- Forgot password link -->
                <div class="forgot mt-2" style="margin-top: 5px;">
                    <small><a href="../customer/find_account.php">Forgot password?</a></small>
                </div>
                
                <!-- Login button -->
                <div class="text-center mt-2 mb-2 h6">
                    <button type="submit" class="btn btn-block btn-primary">Login</button>
                </div>
            </form>

            <hr>
            <!-- Register link -->
            <h6 class="text-center small"><a href="../customer/resend_verification.php">Account not verified? </a></h6>

            <?php
                if (isset($_GET['selected_venue'])) {
                    $selected_venue = $_GET['selected_venue'];
                    echo '<h6 class="text-center small">Don\'t have an account? <a href="../customer/register.php?selected_venue=' . $selected_venue . '">Register.</a></h6>';
                } else {
                    echo '<h6 class="text-center small">Don\'t have an account? <a href="../customer/register.php">Register.</a></h6>';
                }
            ?>
        </div>
    </div>
</div>