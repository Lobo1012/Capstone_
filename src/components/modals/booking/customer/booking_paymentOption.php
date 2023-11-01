<!-- Customer event book form -->
<div class="modal fade" id="customerBookPayModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking</b></h4>
            </div>

            <div class="modal-body">
            <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Event Name input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="eventName" readonly>
                            </div>
                        </div>

                        <!-- Organization input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="org">Organization</label>
                                <input type="text" name="organization" class="form-control" id="org" readonly>
                            </div>
                        </div>      
                    </div>

                    <!-- Event type input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event_type">Event Type</label>
                                <input type="text" name="event_type" class="form-control" id="event_type" readonly>
                            </div>
                        </div>
                        <!-- venue input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venueName">Venue</label>
                                <input type="text" name="venue" class="form-control" id="venueName" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Event start datetime -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event-start">Event Started</label>
                                <input id="event_started" name="event_started" id="event-start" class="form-control" readonly>
                            </div>
                        </div>

                         <!-- Event end datetime -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event-end">Event Ended</label>
                                <input id="event_ended" name="event_ended" id="event-end" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                     <!-- Equipments input -->
                    <div class="form-group">
                        <label class="h6" for="equipment">Equipments</label>
                            <input id="equipments_" name="equipment" id="equipment" class="form-control" readonly>
                    </div>

                    <!-- Total price input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="total_price">Total Price</label>
                                <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Payment option select -->
                    <div class="form-group">
                        <label class="h6" for="payment_option">Payment Options</label>
                            <select name="payment_option" class="form-select" id="payment_option" required>
                                <option value="">None</option>
                            </select>
                        </div>
                    </form>
                </div>
            
                <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="bookedit-form">Update</button>
            </div>
        </div>
    </div>
</div>




