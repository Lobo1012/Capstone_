<!-- Approver account register -->
<div class="modal fade" id="addApprover" tabindex="-1" role="dialog" aria-labelledby="AddApprover" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddApprover"><b>Add Approver Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/approver/approver_register.php" id="register-form" method="post"
                    autocomplete="on">
                    <div class="row">
                        <!-- First Name Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" class="form-control" name="register-firstname" id="firstname">
                            </div>
                        </div>

                        <!-- Last Name Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="register-lastname" id="lastname">
                            </div>
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="email" class="form-control" name="register-email" id="email">
                    </div>

                    <!-- Phone Input -->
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