<!-- Verify booking form content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Verify booking</h3>
                <form class="needs-validation" method="post" action="../../src/components/core/admin/verify/verify_booking.php" novalidate id="qr_form">
                    <video class="rounded-lg w-100 h-50 shadow" id="preview"></video>
                    <div class="input-group mb-2 mt-4">
                        <input type="text" class="input form-control" name="text" id="text" readonly placeholder="Place your QR code in the camera"/>
                    </div>
                </form>
                <!-- Link to homepage -->
                <h6 class="text-center small mt-4">
                    <a href="../../index.php"><i class="bi bi-arrow-left"></i> Back to homepage</a>
                </h6>
            </div>
        </div>
    </div>