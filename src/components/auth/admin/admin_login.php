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
                        <input type="password" class="form-control password" name="admin-password" id="password">
                    </div>

                    <!-- Checkbox Password -->
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="show toggle-password custom-control-input" id="toggle-password" style="cursor:pointer">
                        <label class="custom-control-label" for="toggle-password">Show password</label>
                    </div>
                    
                    <!-- Fogot password link -->
                    <div class="forgot mt-2" style="margin-top: 5px;">
                        <small><a href="../admin/find_account.php">Forgot password?</a></small>
                    </div>
                    
                    <!-- Login button -->
                    <div class="text-center mt-2 mb-2 h6">
                        <button class="btn btn-block btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>