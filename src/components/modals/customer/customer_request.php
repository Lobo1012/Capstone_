<!-- Customer event request form -->
<div class="modal fade" id="request">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Event name input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="event" required>
                            </div>
                        </div>

                        <!-- Organization input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="organization">Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization" required>
                            </div>
                        </div>      
                    </div>

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <textarea type="text" name="description" class="form-control" id="description" required></textarea>
                    </div>

                    <div class="row">
                        <!-- select venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event_type">Event Type</label>
                                <select name="event_type" class="form-select" id="event_type" required>
                                    <option value="">None</option>
                                    <?= displayEventTypeOptions($pdo) ?>
                                </select>
                            </div>
                        </div>

                        <!-- Venue rate/hour input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="request_venue">Select Venue</label>
                                <select name="venue_name" class="form-select" id="request_venue" required>
                                    <option value="">None</option>
                                    <?= displayVenueOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Date started -->
                    <div class="form-group">
                        <label class="h6" for="event-start">Event Started</label>
                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_started" name="event_started" type="datetime-local" id="event-start" class="form-control" data-td-target="#event_started" required/>
                        </div>
                    </div>

                    <!-- Event ended -->
                    <div class="form-group">
                        <label class="h6" for="event-end">Event Ended</label>
                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_ended" name="event_ended" type="datetime-local" id="event-end" class="form-control" data-td-target="#event_ended" required/>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="h6" for="equipments">Select Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                                <?= displayEquipmentOptions($pdo) ?>
                            </select>
                    </div>

                    <div class="row">
                        <!-- Venue rate/hour input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Venue Rate/hour.</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-2">
                                    <label class="h6">Total Equipment Price</label>
                                    <input type="text" name="equipment_price" class="form-control" id="equip_price" readonly>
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