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
                    <input type="text" name="department-email" id="email" class="form-control" placeholder="Username">
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="department-password" id="password" class="form-control" placeholder="Password" autocomplete="off">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="bi bi-eye-fill" id="show-password"></i></span>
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
        </div>
    </div>
</div>