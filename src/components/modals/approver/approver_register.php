<!-- Approver account register -->
<div class="modal fade" id="addApprover" tabindex="-1" role="dialog" aria-labelledby="AddApprover" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddApprover"><b> Register Approver Account</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/approver/approver_register.php" id="register-form" method="post" autocomplete="on">
                    <div class="row">
                        <!-- First Name Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label for="firstname"> Firstname</label>
                                <input type="text" class="form-control" name="register-firstname" id="firstname">
                            </div>
                        </div>

                        <!-- Last Name Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label for="lastname"> Lastname</label>
                                <input type="text" class="form-control" name="register-lastname" id="lastname">
                            </div>
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div class="mb-2">
                        <label for="email"> Email</label>
                        <input type="email" class="form-control" name="register-email" id="email">
                    </div>

                    <!-- Phone Input -->
                    <div class="mb-2">
                        <label for="phone"> Contact Number</label>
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