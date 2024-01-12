<!-- Verify booking form content -->
<div class="login-box">
    <div class="card shadow rounded-lg">
        <div class="card-body rounded-lg">
            <h3 class="text-gray-900 text-center mt-2 mb-4">Verify booking</h3>
                <form class="needs-validation" method="post" action="../../src/components/core/admin/verify/verify_booking.php" novalidate id="qr_form">
                    <video class="rounded-lg w-100 shadow" id="preview"></video>
                    <input type="hidden" class="input form-control" name="text" id="text" readonly placeholder="Place your QR code in the camera"/>
                </form>
                <!-- Link to homepage -->
                <div class="text-center mt-2 mb-2 h6">
                    <a href="../../index.php" type="button" class="btn btn-block btn-primary">Back</a>
                </div>
            </div>
        </div>
    </div>