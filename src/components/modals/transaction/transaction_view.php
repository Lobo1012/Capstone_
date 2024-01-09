<!-- Department account display -->
<div class="modal fade" id="displayTransaction">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Transaction details</b></h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Reference Number: </dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Transaction Date: </dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Event Name: </dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue: </dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>
                    <!--Event Duration -->
                    <dt class="col-sm-3">Event Duration (Hr/s): </dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Venue Total: </dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Status: </dt>
                    <dd id="display_status" class="col-sm-9 font-weight-normal"></dd>
                    <dt class="col-sm-3">Payment Type: </dt>
                    <dd id="display_Type" class="col-sm-9 font-weight-normal"></dd>
                    <!-- <dt class="col-sm-3">Reference Number </dt>
                    <dd id="displayRefNumber" class="col-sm-9 font-weight-normal"></dd> -->
                    <dt class="col-sm-3">Total Amount: </dt>
                    <dd id="display_totalAmount" class="col-sm-9 font-weight-normal"></dd>
                </dl>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="updateReferenceModal" tabindex="-1" role="dialog" aria-labelledby="UpdateRefNumber"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="UpdateRefNumber"><b>Update GCash Reference Number</b></h4>
        </div>

        <div class="modal-body">
            <h5 class="bold description text-warning">Please double-check the reference number you entered!</h5>

            <form action="../components/core/admin/booking/customer/update_gcashrefno.php" id="update-booking-form" method="POST">
                <!-- Hidden Id -->
                <input type="hidden" name="update_id" class="id" >
                <input type="hidden" name="customer_id" class="booker_id">

                <div class="form-group">
                    <label class="h6" >Reference Number:</label>
                    <input type="number" name="reference_number" id="refNumInput" class="form-control">
                </div>
            </form>
        </div>
            <div class="modal-footer">
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btn-sm" form="update-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="changePaymentMethodModal">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Change Payment Method</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/edit_booking.php" class="form-horizontal" id="changePaymentmethod" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">
                    <div class="form-group">
                        <h5>Current Payment Method: <b><span class="payment_type"></span></b></h5>
                    </div>
                    <div class="form-group">
                        <label class="h6" for="payment_option">Payment options</label>
                                <!-- Cash -->
                            <div class="mb-2 icheck-primary">
                                <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash'>
                                <label class="form-check-label" for="payment_option1">Cash (Walk-in payment)</label>
                            </div>
                                <!-- Paypal -->
                            <div class="mb-2 icheck-primary">
                                <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'Paypal'>
                                <label class="form-check-label" for="payment_option2">Paypal</label>
                            </div>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Request button -->
                <button class="btn btn-primary btn-sm" form="changePaymentmethod">Change</button>
            </div>
        </div>
    </div>
</div>

