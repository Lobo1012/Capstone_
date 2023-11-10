<!-- Register content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h4 class="text-gray-900 mt-4"><strong>Request</strong> Department Account</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/department/department_register.php" id="form" method="post" autocomplete="on">
                <div class="row">
                    <!-- First name input -->
                    <div class="col">
                        <div class="mb-2">
                            <label class="h6" for="firstname">First Name</label>
                            <input type="text" class="form-control" name="register-first-name" id="firstname">
                        </div>
                    </div>
                    
                    <!-- Last name input -->
                    <div class="col">
                        <div class="mb-2">
                            <label class="h6" for="lastname">Last Name</label>
                            <input type="text" class="form-control" name="register-last-name" id="lastname">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <!-- Contact input-->
                        <div class="mb-2">
                            <label class="h6" for="phone">Contact Number</label>
                            <input type="number" class="form-control" name="register-phone" id="phone">
                        </div>
                    </div>

                    <div class="col">
                        <!-- Email input -->
                        <div class="mb-2">
                            <label class="h6" for="email">Email</label>
                            <input type="email" class="form-control" name="register-email" id="email">
                        </div>
                    </div>
                </div>

                <!-- Department name input -->
                <div class="mb-2">
                    <label class="h6" for="dept_name">Department Name</label>
                    <input type="text" class="form-control" name="register-dept_name" id="dept_name">
                </div>

                <!-- Password input -->
                <!-- <div class="mb-2">
                    <label class="h6" for="password">Password</label>
                    <input type="password" class="form-control" name="register-password" id="password">
                </div> -->

                <!-- Show password checkbox -->
                <!-- <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                            <label class="h6" for="toggle-password">Show password</label>
                        </div>
                    </div>
                </div> -->
                <br>

                <!-- Register button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Request</button>
                </div>
            </form>

            <hr>
            
            <!-- Link to login -->
            <p class="text-center small">Have an account? <a href="../department/index.php">Login!</a></p>
        </div>
    </div>
</div>