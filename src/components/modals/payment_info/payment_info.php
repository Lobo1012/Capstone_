<!-- Payment Info -->
<div class="modal fade" id="paymentInfomodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddVenue"><b>Payment Info</b></h4>
            </div>

            <div class="modal-body">
                <form action="#" id="venue_create" method="POST" enctype="multipart/form-data">
                        <!-- Payment Info input-->
                        <div class="mb-2">
                            <label class="h6" for="gcash">Gcash Number</label>
                            <input type="number" name="gcash" class="form-control" id="gcash" required>
                        </div>

                        <!-- Qr Code -->
                        <div class="mb-2">
                            <label class="h6" for="qr_code">Qr Code</label>
                                <div class="custom-file">
                                    <input type="file" name="qr_code" class="custom-file-input" id="qr_code">
                                        <label class="custom-file-label" for="qr_code">Choose Qr Code</label>
                                    </div>
                                <div id="preview-qr" class="preview-container"></div>
                            </div>
                        </div>
                    </form>            
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="updatePaymentInfo" class="btn btn-primary btn-sm" form="paymentInfo">Update</button>
            </div>
        </div>
    </div>
</div>