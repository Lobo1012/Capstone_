<!-- Customer Register Content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h4 class="text-gray-900 mt-4"><strong>Create</strong> an Account</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/customer/customer_register.php" id="register-form" method="post" autocomplete="on">
                <div class="row">
                    <!-- First Name Input-->
                    <div class="col">
                        <div class="mb-2">
                            <label class="h6" for="firstname">First Name</label>
                            <input type="text" class="form-control" name="register-first-name" id="firstname">
                        </div>
                    </div>

                    <!-- Last Name Input -->
                    <div class="col">
                        <div class="mb-2">
                            <label class="h6" for="lastname">Last Name</label>
                            <input type="text" class="form-control" name="register-last-name" id="lastname">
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

                <!-- Address Input -->
                <div class="mb-2">
                    <label class="h6" for="address">Address</label>
                    <input type="text" class="form-control" name="register-address" id="address">
                </div>

                <!-- Password Input -->
                <div class="mb-2">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control" name="register-password" id="password">
                </div>

                <!-- Show Password Checkbox-->
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show Password</label>
                        </div>
                    </div>
                </div>

                <!-- Register button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Register</button>
                </div>
            </form>

            <hr>

            <!-- Login Link -->
            <p class="text-center small">Have an account? <a href="../customer/index.php">Login!</a></p>
        </div>
    </div>
</div>