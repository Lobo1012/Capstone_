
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

                    <!-- Event Name -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="eventName" readonly>
                            </div>
                        </div>

                        <!-- Organization -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Organization</label>
                                <input type="text" name="organization" class="form-control" id="org" readonly>
                            </div>
                        </div>      
                    </div>

                    <!-- select venue -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Event Type</label>
                                <input type="text" name="event_type" class="form-control" id="event_type" readonly>
                            </div>
                        </div>
                        <!--  venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Venue</label>
                                <input type="text" name="venue" class="form-control" id="venueName" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Event Started</label>
                                <input id="event_started" name="event_started" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Event Ended</label>
                                <input id="event_ended" name="event_ended" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="h6">Equipments</label>
                            <input id="equipments_" name="equipment" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label class="h6">Update Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                                <option value=""data-price="0">None</option>
                                <?php displayEquipmentOptions($pdo) ?>
                            </select>
                        </div>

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




