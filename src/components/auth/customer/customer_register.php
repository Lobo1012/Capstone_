<!-- Customer register content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Create Account</h3>
            
            <form action="../components/core/auth/customer/customer_register.php" id="register-form" method="post" autocomplete="on">
                <div class="row">
                    <!-- First name input-->
                    <div class="col">
                        <div class="input-control mb-2">
                            <label class="h6" for="firstname">First Name</label>
                            <input type="text" class="form-control" name="register-first-name" id="firstname">
                            <div class="error"></div>
                        </div>
                    </div>

                    <!-- Last name input -->
                    <div class="col">
                        <div class="input-control mb-2">
                            <label class="h6" for="lastname">Last Name</label>
                            <input type="text" class="form-control" name="register-last-name" id="lastname">
                            <div class="error"></div>
                        </div>
                    </div>
                </div>

                <!-- Email input -->
                <div class="row">
                    <div class="col">
                        <div class="input-control mb-2">
                            <label class="h6" for="email">Email</label>
                            <input type="email" class="form-control" name="register-email" id="email">
                            <div class="error"></div>
                        </div>
                    </div>

                    <!-- Phone input -->
                    <div class="col">
                        <div class="input-control mb-2">
                            <label class="h6" for="phone">Phone Number</label>
                            <input type="number" class="form-control" name="register-phone" id="phone" placeholder="63 +">
                            <div class="error"></div>
                        </div>
                    </div>
                </div>

                <!-- Address input -->
                <div class="input-control mb-2">
                    <label class="h6" for="address">Address</label>
                    <input type="text" class="form-control" name="register-address" id="address">
                    <div class="error"></div>
                </div>

                <!-- Password Input -->
                <div class="input-control mb-2">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control password" name="register-password" id="password">
                    <div class="error"></div>
                </div>

                <!-- Re-enter Password Input -->
                <div class="input-control mb-2">
                    <label class="h6" for="reenter-password">Re-enter Password</label>
                    <input type="password" class="form-control password" name="reenter-password" id="reenter-password">
                    <div class="error"></div>
                </div>

                <!-- Checkbox Password -->
                <div class="icheck-primary mt-3">
                    <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                    <label class="form-check-label" for="toggle-password">Show password</label>
                </div>
                <hr>

                <!-- Terms and condition -->
                <div class="mb-2 icheck-primary">
                    <input type="checkbox" id="acceptTermsCheckbox" class="form-check-input" required>
                    <label for="acceptTermsCheckbox" class="form-check-label">
                        <h6 class="mt-1">By clicking "Register", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">terms of service.</a></h6>
                    </label>
                    
                </div>
                
                <!-- Register button -->
                <div class="text-center mt-2 mb-2">
                    <button type="submit" class="btn btn-block btn-primary">Register</button>
                </div>
            </form>
            <hr>

            <!-- Login link -->
            <?php
                if (isset($_GET['selected_venue'])) {
                    $selected_venue = $_GET['selected_venue'];
                    echo '<h6 class="text-center small">Already have an account?<a href="../customer/index.php?selected_venue=' . $selected_venue . '"> Login.</a></h6>';
                } else {
                    echo '<h6 class="text-center small">Already have an account?<a href="../customer/index.php"> Login.</a></h6>';
                }
            ?>
        </div>
    </div>
</div>
