<!-- Customer register content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Create Account</h3>
                <form action="../components/core/auth/customer/customer_register.php" id="register-form" method="post" autocomplete="on">
                    <div class="row">
                        <!-- First name input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" class="form-control" name="register-first-name" id="firstname" required>
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" class="form-control" name="register-last-name" id="lastname" required>
                            </div>
                        </div>
                    </div>

                    <!-- Email input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="email" class="form-control" name="register-email" id="email" required>
                    </div>

                    <!-- Phone input -->
                    <div class="mb-2">
                        <label class="h6" for="phone">Contact Number</label>
                        <input type="number" class="form-control" name="register-phone" id="phone" required>
                    </div>

                    <!-- Address input -->
                    <div class="mb-2">
                        <label class="h6" for="address">Address</label>
                        <input type="text" class="form-control" name="register-address" id="address" required>
                    </div>

                    <!-- Password input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="register-password" id="password" required>
                    </div>

                    <!-- Password input -->
                    <div class="mb-2">
                        <label class="h6" for="password">Re-enter Password</label>
                        <input type="password" class="form-control password" name="register-password" id="password" required>
                    </div>

                    <!-- Show password checkbox-->
                    <input type="checkbox" class="show">
                    <label class="h6" for="toggle-password">Show password</label>
                    
                    <!-- Register button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
                <hr>
                <!-- Login link -->
                <h6 class="text-center small">Already have an account?<a href="../customer/index.php"> Login.</a></h6>
            </div>
        </div>
    </div>