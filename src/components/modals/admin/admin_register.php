<!-- Admin account register -->
<div class="modal fade" id="admin-register-modal" tabindex="-1" role="dialog" aria-labelledby="admin-register" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-register"><b>Add Admin Account</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/admin/admin_register.php" id="register-form" method="post">
                    <div class="row">
                        <!-- Username Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" name="register-username" id="username">
                            </div>
                        </div>

                        <!-- Email Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Number Input -->
                    <div class="mb-2">
                        <label for="phone">Contact Number</label>
                        <input type="number" class="form-control" name="register-phone" id="phone" maxlength="11">
                    </div>

                    <!-- Password Input -->
                    <div class="mb-2">
                        <label for="password"> Password</label>
                        <input type="password" class="form-control" name="register-password" id="password">
                    </div>

                    <!-- Show Password Checkbox-->
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icheck-primary">
                                <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                                <label for="toggle-password"> Show password</label>
                            </div>
                        </div>
                    </div>

                    <!-- Register button -->
                    <div class="text-center mt-2 mb-3">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>