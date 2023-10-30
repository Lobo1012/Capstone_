<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h4 class="text-gray-900 mt-4"><strong>Sign</strong> In</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/admin/admin_login.php" method="post">
                <!-- Username input -->
                <div class="mb-3">
                    <label class="h6" for="username">Username</label>
                    <input type="text" name="admin-username" id="username" class="form-control" autocomplete="off">
                </div>

                <!-- Password input -->
                <div class="mb-3">
                    <label class="h6" for="password">Password</label>
                    <input type="password" name="admin-password" id="password" class="form-control"autocomplete="off">
                </div>

                <!-- Toggle show and hide password -->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show Password</label>
                        </div>
                    </div>
                </div>

                <!-- Login button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Login</button>
                </div>
            </form>

            <hr>

            <!-- Link to forgot password -->
            <p class="text-center small">
                <a href="../admin/forgot_pass.php">Forgot password?</a>
            </p>
        </div>
    </div>
</div>