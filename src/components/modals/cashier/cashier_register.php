<!-- Cashier account register -->
<div class="modal fade" id="addCashier" tabindex="-1" role="dialog" aria-labelledby="AddCashier" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddCashier"><b>Add Cashier Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/cashier/cashier_register.php" id="register-form" method="post" autocomplete="off">
                    <div class="row">
                        <!-- First Name Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" class="form-control" name="register-firstname" id="firstname" required>
                            </div>
                        </div>

                        <!-- Last Name Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="register-lastname" id="lastname" required>
                            </div>
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="email" class="form-control" name="register-email" id="email" required>
                    </div>

                    <!-- Phone Input -->
                    <div class="mb-2">
                        <label class="h6" for="phone">Contact Number</label>
                        <input type="number" class="form-control" name="register-phone" id="phone" required>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control" name="register-password" id="password" required>
                    </div>
                    
                    <!-- Show Password Checkbox-->
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icheck-primary">
                                <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                                <label class="h6" for="toggle-password">Show password</label>
                            </div>
                        </div>
                    </div>

                    <!-- Register button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>