<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h3 class="text-gray-900 mt-4">Reset Your Password</h3>
        </div>

        <div class="card-body">

            <form action="../components/core/admin/change_password/customer_reset_pass.php" class="form-horizontal" id="reset-password-form" method="POST" autocomplete="off">
                        <!-- Hidden Email -->
                        <input type="hidden" name="email" value="<?= $_SESSION['reset_email']?>"/>

                        <div class="row">
                            <!-- New password input -->
                            <div class="col">
                                <div class="mb-2">
                                    <label class="h6" for="new-pass">New Password</label>
                                    <div class="input-group">
                                        <input type="password" name="new-pass" class="form-control" id="new-pass" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fa fa-eye" id="show-new-password"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Re-type new password input -->
                            <div class="col">
                                <div class="mb-2">
                                    <label class="h6" for="retype-new-pass">Re-type New Password</label>
                                    <div class="input-group">
                                        <input type="password" name="retype-new-pass" class="form-control" id="retype-new-pass" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fa fa-eye" id="show-retype-new-password"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
            </form>

            <hr>
            <div class="mt-3 mb-2 text-center">
                <button class="btn btn-primary btn-sm" form="reset-password-form">Change Password</button>
            </div>
            
            <br>
            <p class="mt-3 mb-2 text-center small">
                <a href="../customer/index.php">Login</a>
            </p>
        </div>
    </div>
</div>

