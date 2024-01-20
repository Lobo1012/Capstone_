<!-- Booking Details Modal -->
<div class="modal fade" id="displayCustomerBookingSchedule">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Booking Details</b></h4>
            </div>

            <div class="modal-body">
                <dl class="row h6">
                    <dt class="col-sm-3">Booking Id</dt>
                    <dd id="display_referenceID" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Transaction Date</dt>
                    <dd id="display_transactionDate" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Customer Name</dt>
                    <dd id="display_customerName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Name</dt>
                    <dd id="display_eventName" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue</dt>
                    <dd id="display_venue" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Start</dt>
                    <dd id="display_event_started" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event End</dt>
                    <dd id="display_event_ended" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Event Duration (Hr/s)</dt>
                    <dd id="display_venueDuration" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments</dt>
                    <dd id="display_equipments" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Venue Total</dt>
                    <dd id="display_venueTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Equipments Total</dt>
                    <dd id="display_equipmentTotal" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Booking Status</dt>
                    <dd id="display_booking_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Status</dt>
                    <dd id="display_payment_status" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Payment Type</dt>
                    <dd id="display_payment_type" class="col-sm-9 font-weight-normal"></dd>

                    <dt class="col-sm-3">Total Amount</dt>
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

<!-- Confirm GCash Payment Modal -->
<div class="modal fade" id="GcashConfirmModal" tabindex="-1" role="dialog" aria-labelledby="Paidbooking" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Confirm GCash Payment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/gcash_payment2.php" id="Paid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="paid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Are you sure you want to confirm this Gcash payment and Set the status of this GCash Payment as 'Paid'?</h5>

                <h6 class="bold description mt-4">Please double-check the reference number below.</h6>

                <h6><strong>Reference number</strong> <span id="reference_number" class="font-weight-bold text-primary"></span></h6>

                <h6><strong>Sender</strong> <span id="sender" class="font-weight-bold text-default"></span></h6>

                <div class="screenshot text-center"></div>

                <h6 class="font-weight-bold text-center text-muted">GCash Payment Screenshot</h6>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Booking GCash Payment -->
<div class="modal fade" id="UndoGcashPaidModal" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Undo Paid GCash Payment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/undo_booking2.php"
                    id="Unpaid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="unpaid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark this GCash payment as "Unpaid"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Unpaid Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Mark as Unpaid</button>
            </div>
        </div>
    </div>
</div>

<!-- Unverify GCash Payment Modal -->
<div class="modal fade" id="notifyCustomerModal" tabindex="-1" role="dialog" aria-labelledby="DisapproveRequest" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DisapproveRequest">Unverify GCash Payment</h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to set the status 'Unverified' of this GCash payment?</h5>

                <form action="../components/core/admin/booking/customer/unverify_payment.php2" id="notify-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="unverify_id" class="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">

                    <div class="form-group">
                        <label class="h6" for="reason">Reason</label>
                        <div class="mb-2 icheck-primary">
                            <input class="form-check-input" type="radio" id="gcash_not_found" name="reason" value="gcash_not_found" required>
                            <label class="form-check-label" for="gcash_not_found">GCash reference number is not found in the transaction history.<span class="text-muted">The customer will be advised to check if their reference number is correct and update it if there is a typo.</span></label>
                        </div>

                        <div class="mb-2 icheck-primary">
                            <input class="form-check-input" type="radio" id="other_reason" name="reason" value="other" required>
                            <label class="form-check-label" for="other_reason">Other Reason (Please Specify)</label>
                            <textarea type="text" name="message" class="form-control mt-2" id="message" placeholder="Please specify the reason for Unverified." disabled></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Send button -->
                <button class="btn btn-primary btn-sm" form="notify-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Failed GCash Payment Modal -->
<div class="modal fade" id="markFailedModal" tabindex="-1" role="dialog" aria-labelledby="MarkFailed" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="MarkFailed">Failed GCash Payment</h4>
            </div>

            <div class="modal-body">
                <h5 class="bold description">Do you want to set the status 'Failed' of this GCash payment?</h5>

                <form action="../components/core/admin/booking/customer/failed_payment2.php" id="failed-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="failed_id" class="id">

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">

                    <div class="form-group">
                        <label class="h6" for="reason2">Reason</label>
                        <div class="mb-2 icheck-primary">
                            <input class="form-check-input" type="radio" id="gcashPaymentFailed" name="reason2" value="gcashPaymentFailed" required>
                            <label class="form-check-label" for="gcashPaymentFailed">Customers GCash payment failed.<span class="text-muted">There is no valid proff that the customer pay via GCash and his/her entered reference number is not valid.</span></label>
                        </div>

                        <div class="mb-2 icheck-primary">
                            <input class="form-check-input" type="radio" id="other_reason2" name="reason2" value="other2" required>
                            <label class="form-check-label" for="other_reason2">Other Reason (Please Specify)</label>
                            <textarea type="text" name="message2" class="form-control mt-2" id="message2" placeholder="Please specify the reason for Failure." disabled></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm button -->
                <button class="btn btn-danger btn-sm" form="failed-form">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Undo Failed Payment Modal -->
<div class="modal fade" id="UndoFailedModal" tabindex="-1" role="dialog" aria-labelledby="UndoFailed"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="UndoFailed"><b>Undo Failed Payment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/undo_failed2.php" id="undoFailed-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="undo_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to undo the status 'Failed' in this GCash Payment?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm Button -->
                <button class="btn btn-danger btn-sm" form="undoFailed-form">Confirm</button>
            </div>
        </div>
    </div>
</div>