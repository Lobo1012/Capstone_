<!-- Verify booking form content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2">Verify Booking</h3>
            <p class="small text-center text-danger"><strong>Check your reference number at the bottom of the Printed contract!</strong></p>
                <form action="../components/core/admin/verify/verify_booking.php" method="post" autocomplete="off">
                    <!-- Reference No input -->
                    <div class="mb-3">
                        <label class="h6" for="verify_booking">Reference No.</label>
                        <input type="number" class="form-control" name="verify_booking" id="verify_booking" placeholder="Enter Booking Reference No." required>
                    </div>
                    
                    <!-- Verify button -->
                    <div class="text-center mt-2 mb-3 h6">
                        <button class="btn btn-block btn-primary">Verify</button>
                    </div>
                </form>

                <!-- Link to homepage -->
                <h6 class="text-center small">
                    <a href="../../index.php"><i class="bi bi-arrow-left"></i> Back to Homepage</a>
                </h6>
            </div>
        </div>
    </div>