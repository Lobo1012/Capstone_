<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2">Verify Email</h3>
            <p class="small text-center mb-4">Please enter your email to verify your account. </p>
                <form action="../components/core/auth/customer/resend_verify.php" method="post">

                    <!-- Email input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="text" name="find-email" id="email" class="form-control" required>
                    </div>

                    <!-- Search -->
                    <div class="text-center mt-3 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">Submit</button>
                    </div>   
                </form>

                <hr>
                <!-- forgot password link -->
                <h6 class="text-center small">
                    <a href="../customer/index.php"><i class="bi bi-arrow-left"></i> Back to Login</a>
                </h6>
            </div>
        </div>
    </div>