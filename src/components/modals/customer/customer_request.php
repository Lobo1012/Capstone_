<!-- Customer event request form -->
<div class="modal fade" id="request">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request new</b></h4>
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
                                <input type="text" name="event_name" class="form-control" id="event">
                            </div>
                        </div>

                        <!-- Organization -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization">
                            </div>
                        </div>      
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label> Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <!-- select venue -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Event Type</label>
                                    <select name="event_type" class="form-select" id="event_type">
                                        <option value="">None</option>
                                            <?php displayOptions($pdo) ?>
                                        </select>
                                    </div>
                                </div>
                    
                        <!-- Select venue -->
                        <div class="col">
                            <div class="mb-2">
<<<<<<< Updated upstream
                                <label>Select Venue</label>
                                <select name="venue_name" class="form-select" id="request_venue">
                                <option value="">None</option>
                                <?php displayVenueOptions($pdo) ?>
=======
                                <label class="h6">Select Venue</label>
                                <select name="venue_name" class="form-select" id="venue">
                                    <option value="">None</option>
                                    <?php displayVenueOptions($pdo) ?>
>>>>>>> Stashed changes
                                </select>
                            </div>
                        </div>

                    </div>

                    <!-- Date started -->
                    <div class="form-group">
                        <label class="h6">Event Started</label>
                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_started" name="event_started" type="datetime-local" class="form-control" data-td-target="#event_started"/>
                        </div>
                    </div>

                    <!-- Event ended -->
                    <div class="form-group">
                        <label class="h6">Event Ended</label>
                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_ended" name="event_ended" type="datetime-local" class="form-control" data-td-target="#event_ended"/>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Select Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                                <option value=""data-price="0">None</option>
                                <?php displayEquipmentOptions($pdo) ?>
                            </select>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label>Venue Price</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                            </div>
                        </div>
                    
                        <!-- Select venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label>Equipment Price</label>
                                <input type="text" name="equip_price" class="form-control" id="equip_price" readonly>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Request button -->
                <button class="btn btn-primary btn-sm" form="request-form">Request</button>
            </div>
        </div>
    </div>
</div>