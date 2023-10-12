<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center mt-4">
            <h4 class="text-gray-900 mt-4"><strong>Sign</strong> in.</h4>
        </div>
        <div class="card-body login-card-body rounded-lg">
            <?php
				if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-danger mt-20">';
                    echo '<p>' . $_SESSION['error'] . '</p>';
                    echo '</div>';
                    unset($_SESSION['error']);
				}
			?>
            <form action="../components/core/auth/admin/admin_login.php" method="post">
                <!-- Username -->
                <div class="mb-3">
                    <label for="username">Username</label>
                    <input type="text" name="admin-username" id="username" class="form-control">
                </div>
                <!-- Password -->
                <div class="mb-3">
                    <label for="password">Password</label>
                    <input type="password" name="admin-password" id="password" class="form-control">
                </div>
                <!-- Show password -->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label for="toggle-password">Show password</label>
                        </div>
                    </div>
                </div>
                <!-- Login button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">LOGIN</button>
                </div>
            </form>
            <hr>
            <!-- Link to forgot password -->
            <p class="text-center">
                <a href="../admin/forgot_pass.php">Forgot password?</a>
            </p>
        </div>
    </div>
</div>