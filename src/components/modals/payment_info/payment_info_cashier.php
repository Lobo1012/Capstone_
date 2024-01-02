<!-- Payment Info -->
<div class="modal fade" id="paymentInfoCashiermodal" tabindex="-1" role="dialog" aria-labelledby="gcash" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="gcash"><b>Update GCash</b></h4>
            </div>

            <?php
                // Check if GCash data exists
                if ($gcash) {
                    $gcash_number = $gcash['gcash_number'];
                } 
            ?>

            <div class="modal-body">
                <form action="../components/core/admin/payment_info/payment_info_cashier_edit.php" id="paymentInfo" method="POST" enctype="multipart/form-data">
                    <!-- Payment Info input-->
                    <div class="mb-2">
                        <label class="h6" for="gcash">GCash Number</label>
                        <input type="number" name="gcash_number" class="form-control" id="gcash" value="<?= htmlspecialchars($gcash_number) ?>" required>
                    </div>

                    <!-- Qr Code -->
                    <div class="mb-2">
                        <label class="h6" for="qr_code">GCash QR Code</label>
                            <div class="custom-file">
                                <input type="file" name="gcash_qr_code" class="custom-file-input" id="qr_code" required>
                                <label class="custom-file-label" for="qr_code">Choose QR Code</label>
                            </div>
                        <div id="preview-qr" class="preview-container"></div>
                    </div>
                </form>            
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="paymentInfo">Update</button>
            </div>
        </div>
    </div>
</div>