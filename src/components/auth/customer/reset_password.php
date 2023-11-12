<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h3 class="text-gray-900 mt-4">Reset Your Password</h3>
        </div>

        <div class="card-body">
            <form action="../components/core/auth/customer/customer_reset.php" method="post">

                <!-- Email input -->
                <div class="mb-3">
                    <label class="h6" for="email">Enter New Password:</label>
                    <input type="password" name="pass1"  class="form-control" required />
                </div>

                <!-- Email input -->
                <div class="mb-3">
                    <label class="h6" for="email">Re-Enter New Password:</label>
                    <input type="password" name="pass2"  class="form-control" required />
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>

            <hr>
            <p class="mt-3 mb-2 text-center small">
                <a href="../customer/index.php">Login</a>
            </p>
        </div>
    </div>
</div>