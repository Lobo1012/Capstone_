<!-- Department account display -->
<div class="modal fade" id="displayTransaction">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Transaction Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference ID: </dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Transaction Date: </dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Name: </dt>
                    <dd id="display_customerName" class="col-sm-9 font-weight-normal"></dd>
                    <!-- Original Venue hr Price -->
                    <dt class="col-sm-3">Venue Price (Hr/s): </dt>
                    <dd id="display_venuePrice" class="col-sm-9 font-weight-normal"></dd>
                    <!-- Original Equipment Price -->
                    <dt class="col-sm-3">Equipment Price: </dt>
                    <dd id="display_equipmentPrice" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Equipments: </dt>
                    <dd id="display_equipments" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue Total: </dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Equipments Total: </dt>
                    <dd id="display_equipmentTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Status: </dt>
                    <dd id="display_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Total Amount: </dt>
                    <dd id="display_totalAmount" class="col-sm-9 font-weight-normal"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <a href="../components/core/admin/pdf/report_transaction.php" class="btn btn-primary btn-sm" form="edit-form">Download Pdf</a>
            </div>
        </div>
    </div>
</div>