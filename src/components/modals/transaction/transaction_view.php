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
                        <dt class="text-muted h6">Reference ID</dt>
                        <dd id="display_referenceID" class="small"></dd>
                        <dt class="text-muted h6">Transaction Date</dt>
                        <dd id="display_transactionDate" class="small"></dd>
                        <dt class="text-muted h6">Name</dt>
                        <dd id="display_customerName" class="small"></dd>
                        <!-- Original Venue hr Price -->
                        <dt class="text-muted h6">Venue Price (Hr/s)</dt>
                        <dd id="display_venuePrice" class="small"></dd>
                        <!-- Original Equipment Price -->
                        <dt class="text-muted h6">Equipment Price</dt>
                        <dd id="display_equipmentPrice" class="small"></dd>
                        <dt class="text-muted h6">Venue</dt>
                        <dd id="display_venue" class="small"></dd>
                        <dt class="text-muted h6">Equipments</dt>
                        <dd id="display_equipments" class="small"></dd>
                        <dt class="text-muted h6">Venue Total</dt>
                        <dd id="display_venueTotal" class="small"></dd>
                        <dt class="text-muted h6">Equipments Total</dt>
                        <dd id="display_equipmentTotal" class="small"></dd>
                        <dt class="text-muted h6">Status</dt>
                        <dd id="display_status" class="small"></dd>
                        <dt class="text-muted h6">Total Amount</dt>
                        <dd id="display_totalAmount" class="small"></dd>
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