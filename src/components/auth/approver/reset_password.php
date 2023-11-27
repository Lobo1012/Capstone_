<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Reset Your Password</h3>
                <form action="../components/core/admin/change_password/approver_reset_pass.php" class="form-horizontal"
                    id="reset-password-form" method="POST" autocomplete="off">
                    <!-- Hidden Email -->
                    <input type="hidden" name="email" value="<?= $_SESSION['reset_email'] ?>" />
                    
                    <div class="mb-2">
                        <label class="h6" for="new-password">New Password</label>
                        <div class="input-group">
                            <input type="password" name="new-password" class="form-control" id="new-pass" required>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="bi bi-eye-fill" id="show-new"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="h6" for="retype-new-pass">Re-type New Password</label>
                        <div class="input-group">
                            <input type="password" name="retype-new-password" class="form-control" id="retype-new-pass" required>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="bi bi-eye-fill" id="show-retype"></i>
                                </span>
                            </div>
                        </div>
                    </div>


                    <!-- Login button -->
                    <div class="text-center mt-3 mb-2 h6">
                        <button class="btn btn-block btn-primary">Reset</button>
                    </div>
                </form>

                <hr>
                <!-- forgot password link -->
                <h6 class="text-center small">
                    <a href="../customer/index.php">Login</a>
                </h6>
            </div>
        </div>
    </div>