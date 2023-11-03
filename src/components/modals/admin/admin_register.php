<!-- Admin account register -->
<div class="modal fade" id="admin-register-modal" tabindex="-1" role="dialog" aria-labelledby="admin-register"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-register"><b>Add Admin Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/admin/admin_register.php" id="register-form" method="post">
                    <div class="row">
                        <!-- Username Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="username">Username</label>
                                <input type="text" class="form-control" name="register-username" id="username">
                            </div>
                        </div>

                        <!-- Email Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Number Input -->
                    <div class="mb-2">
                        <label class="h6" for="phone">Contact Number</label>
                        <input type="number" class="form-control" name="register-phone" id="phone" maxlength="11">
                    </div>

                    <label class="h6" for="password">Password</label>
                    <div class="input-group mb-2">
                        <input type="password" name="register-password" id="password" class="form-control" autocomplete="off">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="bi bi-eye-fill" id="show-password"></i></span>
                            </div>
                        </div>

                    <!-- Register button -->
                    <div class="text-center mt-4 mb-3">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>