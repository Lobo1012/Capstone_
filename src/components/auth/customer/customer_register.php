<!-- Customer register content -->
<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h3 class="text-gray-900 mt-4"><strong>Create</strong> Account</h3>
        </div>

        <div class="card-body rounded-lg">
            <form action="../components/core/auth/customer/customer_register.php" id="register-form" method="post" autocomplete="on">
                <div class="row">
                    <!-- First name input-->
                    <div class="col">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="register-first-name" placeholder="Firstname" id="firstname">
                        </div>
                    </div>

                    <!-- Last name input -->
                    <div class="col">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="register-last-name" placeholder="Lastname" id="lastname">
                        </div>
                    </div>
                </div>

                <!-- Email input -->
                <div class="mb-3">
                    <input type="email" class="form-control" name="register-email" placeholder="Email" id="email">
                </div>

                <!-- Phone input -->
                <div class="mb-3">
                    <input type="number" class="form-control" name="register-phone" id="phone" placeholder="Contact no." maxlength="11">
                </div>

                <!-- Address input -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="register-address" placeholder="Address" id="address">
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="register-password" id="password" class="form-control" placeholder="Password" autocomplete="off">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="bi bi-eye-fill" id="show-password"></i></span>
                        </div>
                    </div>

                <!-- Register button -->
                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">Register</button>
                </div>
            </form>

            <hr>

            <!-- Login link -->
            <h6 class="text-center small">Already have an account?<a href="../customer/index.php"> Login!</a></h6>
        </div>
    </div>
</div>