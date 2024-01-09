<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2">Find your account</h3>
            <p class="small text-center mb-4">Please enter your email to search up your account. </p>
                <form action="../components/core/auth/department/department_find.php" method="post">

                    <!-- Email input -->
                    <div class="mb-2">
                        <label class="h6" for="email">Email</label>
                        <input type="text" name="find-email" id="email" class="form-control" required>
                    </div>

                    <!-- Search -->
                    <div class="text-center mt-3 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">Search</button>
                    </div>   
                </form>

                <hr>
                <!-- forgot password link -->
                <h6 class="text-center small">
                    <a href="../department/index.php"><i class="bi bi-arrow-left"></i> Back to login</a>
                </h6>
            </div>
        </div>
    </div>