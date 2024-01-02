<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Sign In</h3>
                <form action="../components/core/auth/admin/admin_login.php" method="post" autocomplete="off">
                    <!-- Username input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Username</label>
                        <input type="text" class="form-control" name="admin-username" id="username">
                    </div>

                    <!-- Password input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control" name="admin-password" id="password">
                    </div>

                    <!-- Show password checkbox -->
                    <div class="d-flex justify-content-between">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show password</label>
                        </div>
                        <div class="forgot" style="margin-top: 5px;">
                            <small><a href="../admin/find_account.php">Forgot password?</a></small>
                        </div>
                    </div>
                    
                    <!-- Login button -->
                    <div class="text-center mt-2 mb-2 h6">
                        <button class="btn btn-block btn-primary">Login</button>
                    </div>
                </form>

                <!-- Back to sign in options -->
                <h6 class="text-center small mt-3">
                    <a href="../index.php"><i class="bi bi-arrow-left"></i> Back</a>
                </h6>
            </div>
        </div>
    </div>