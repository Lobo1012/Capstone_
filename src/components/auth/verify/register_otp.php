<!-- Register OTP content -->
<div class="register-otp">
    <div class="card shadow rounded-lg">
        <div class="card-body p-5 text-center">
            <h4 class="text-gray-900 mt-4">Register</h4>
            <p class="small">Enter the OTP sent to your email to register.</p>

            <form action="../components/core/auth/customer/customer_register.php" method="post" autocomplete="off">
                <div class="otp mb-4">
                    <input type="number" name="otp-1" />
                    <input type="number" name="otp-2" disabled />
                    <input type="number" name="otp-3" disabled />
                    <input type="number" name="otp-4" disabled />
                    <input type="number" name="otp-5" disabled />
                    <input type="number" name="otp-6" disabled />
                </div>

                <button class="btn btn-block btn-primary">Register</button>
            </form>

            <h6 class="resend text-muted mt-4">
                Didn't receive code? <a href="../resend-register-otp.php">Request again</a>
            </h6>
        </div>
    </div>
</div>