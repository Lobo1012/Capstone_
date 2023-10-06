<div class="register-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h4 class="text-gray-900 mt-4"><strong>Create</strong> an Account.</h4>
        </div>

        <div class="card-body login-card-body rounded-lg">
            <form action="../components/core/auth/customer/customer_register.php" id="register-form" method="post" autocomplete="on">
                <div class="row">
                    <div class="col">
                        <div class="mb-2">
                            <label for="register-firstname">Firstname</label>
                            <input type="text" class="form-control" name="register-first-name" id="register-firstname">
                        </div>
                    </div>

                    <div class="col">
                        <div class="mb-2">
                            <label for="register-lastname">Lastname</label>
                            <input type="text" class="form-control" name="register-last-name" id="register-lastname">
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="register-email">Email</label>
                    <input type="email" class="form-control" name="register-email" id="register-email">
                </div>

                <div class="mb-2">
                    <label for="register-phone">Contact no.</label>
                    <input type="number" class="form-control" name="register-phone" id="register-phone">
                </div>

                <div class="mb-2">
                    <label for="register-password">Password</label>
                    <input type="password" class="form-control" name="register-password" id="register-password">
                </div>

                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <div class="icheck-primary">
                            <input type="checkbox" id="show_pass">
                            <label for="show_pass">Show password</label>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-2 mb-3">
                    <button class="btn btn-block btn-primary">REGISTER</button>
                </div>
            </form>

            <hr>
            
            <p class="text-center">Have an Account? <a href="../customer/index.php">Login!</a></p>
        </div>
    </div>
</div>