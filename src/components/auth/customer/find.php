<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-header text-center">
            <h3 class="text-gray-900 mt-4">Find your account</h3>
        </div>

        <div class="card-body">
            <p class="login-box-msg">Please enter your email to search up your account. </p>
            <form action="../components/core/auth/customer/customer_find.php" method="post">

                <!-- Email input -->
                <div class="mb-3">
                    <label class="h6" for="email">Email</label>
                    <input type="text" name="find-email" id="email" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Search</button>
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