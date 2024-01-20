<!-- Confirm Schedule Modal -->
<div class="modal fade" id="paid">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Confirm title -->
            <div class="modal-header">
                <h4 class="modal-title"><b>Schedule Now?</b></h4>
            </div>

            <!-- Title content -->
            <div class="modal-body">
                <h5 class="bold description">Are you sure to schedule this event name?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Schedule Button -->
                <button class="btn btn-primary btn-sm">Schedule Now</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Cancel Modal -->
<div class="modal fade" id="unpaid">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Confirm title -->
            <div class="modal-header">
                <h4 class="modal-title"><b>Cancel now?</b></h4>
            </div>

            <!-- Title content -->
            <div class="modal-body">
                <h5 class="bold description">Are you sure to cancel this event name?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button type="button" class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Cancel Button -->
                <a href="" class="btn btn-danger btn-sm">Cancel Now</a>
            </div>
        </div>
    </div>
</div>

<!-- View Data -->
<div class="modal fade" id="displayPending">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Schedule Details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Id</dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Transaction Date</dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Name</dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue</dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Duration (Hr/s)</dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments</dt>
                    <dd id="display_equipments" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue Total</dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments Total</dt>
                    <dd id="display_equipmentTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd id="display_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Total Amount</dt>
                    <dd id="display_totalAmount" class="col-sm-9 font-weight-normal"></dd>

                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Downdload PDF -->
                <a href="../components/core/admin/pdf/report_transaction.php" class="btn btn-primary btn-sm" form="edit-form">Download PDF</a>
            </div>
        </div>
    </div>
</div>