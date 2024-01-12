<!-- Register OTP content -->
<div class="register-otp">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-4">Register</h3>
            <p class="small text-center">Enter the OTP sent to your email to register.</p>
            <form action="../components/core/auth/customer/verify_otp.php" method="post" autocomplete="off">
                <div class="otp mb-4">
                    <input type="number" class="form-control" name="otp-1" />
                    <input type="number" class="form-control" name="otp-2" disabled />
                    <input type="number" class="form-control" name="otp-3" disabled />
                    <input type="number" class="form-control" name="otp-4" disabled />
                    <input type="number" class="form-control" name="otp-5" disabled />
                    <input type="number" class="form-control" name="otp-6" disabled />
                </div>
                <!-- Login button -->
                <div class="text-center mt-2 mb-2">
                    <button class="btn btn-block btn-primary">Verify</button>
                </div>
            </form>
            <p class="text-muted text-center small mt-4">
                <?php
                    if (isset($_GET['selected_venue'])) {
                        $selected_venue = $_GET['selected_venue'];
                        echo 'Didn\'t receive code? <a href="../components/core/auth/customer/resend_verify.php?selected_venue=' . $selected_venue . '">Request again</a>';
                    } else {
                        echo 'Didn\'t receive code? <a href="../components/core/auth/customer/resend_verify.php">Request again</a>';
                    }
                ?>
            </p>
        </div>
    </div>
</div>