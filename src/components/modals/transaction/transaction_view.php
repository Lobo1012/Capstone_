<!-- Department account display -->
<div class="modal fade" id="displayTransaction">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Transaction Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">Reference ID</dt>
                        <dd id="display_referenceID" class="fw-bold fs-4"></dd>
                        <dt class="text-muted">Transaction Date</dt>
                        <dd id="display_transactionDate"></dd>
                        <dt class="text-muted">Name</dt>
                        <dd id="display_customerName"></dd>
                        <!-- Original Venue hr Price -->
                        <dt class="text-muted">Venue Price (Hr/s)</dt>
                        <dd id="display_venuePrice"></dd>
                        <!-- Original Equipment Price -->
                        <dt class="text-muted">Equipment Price</dt>
                        <dd id="display_equipmentPrice"></dd>
                        <dt class="text-muted">Venue</dt>
                        <dd id="display_venue"></dd>
                        <dt class="text-muted">Equipments</dt>
                        <dd id="display_equipments"></dd>
                        <dt class="text-muted">Venue Total</dt>
                        <dd id="display_venueTotal"></dd>
                        <dt class="text-muted">Equipments Total</dt>
                        <dd id="display_equipmentTotal"></dd>
                        <dt class="text-muted">Status</dt>
                        <dd id="display_status"></dd>
                        <dt class="text-muted">Total Amount</dt>
                        <dd id="display_totalAmount"></dd>
                    </dl>
                </div>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btn-sm" form="edit-form">Download Pdf</button>
            </div>
        </div>
    </div>
</div>