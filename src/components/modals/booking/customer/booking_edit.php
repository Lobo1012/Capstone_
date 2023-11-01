<!-- Customer event book form -->
<div class="modal fade" id="customerBookEditModal">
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

                    <!-- select venue input -->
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
                        <!-- event start datetime -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event-start">Event Started</label>
                                <input id="event_started" name="event_started" id="event-start" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- event end datetime -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event-end">Event Ended</label>
                                <input id="event_ended" name="event_ended" id="event-end" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- equipments input -->
                    <div class="form-group">
                        <label class="h6" for="equipments">Equipments</label>
                        <input id="equipments_" name="equipment" id="equipments" class="form-control" readonly>
                    </div>

                    <!-- update equipments select -->
                    <div class="form-group">
                        <label class="h6" for="equipments">Update Equipments</label>
                        <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                            <option value=""data-price="0">None</option>
                            <?php displayEquipmentOptions($pdo) ?>
                        </select>
                    </div>

                    <!-- Equipment price input  -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Equipment Price</label>
                                <input type="text" name="equip_price" class="form-control" id="equip_price" readonly>
                            </div>
                        </div>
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




