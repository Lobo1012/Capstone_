<!-- Login content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2">Verify Booking</h3>
            <p class="small text-center text-danger"><strong>Check your reference number at the bottom of the Printed contract!</strong></p>
                <form action="#" method="post" autocomplete="off">
                    <!-- Reference No input -->
                    <div class="mb-3">
                        <label class="h6" for="verify_booking">Reference No</label>
                        <input type="text" class="form-control" name="verify_bookings" id="verify_bookings" placeholder="Enter Booking Reference No.">
                    </div>
                    
                    <!-- if the reference no is unknown or not verified in the database it shows alert modal message, "Booking not Found or Booking not verified" -->
                    <!-- Verify button -->
                    <div class="text-center mt-2 mb-3 h6">
                        <button class="btn btn-block btn-primary">Verify</button>
                    </div>

                    <!-- Link to homepage -->
                    <h6 class="text-center small">
                        <a href="../../index.php"><i class="bi bi-arrow-left"></i> Back to Homepage</a>
                    </h6>
                </form>
            </div>
        </div>
    </div>