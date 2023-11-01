<!-- Customer event book form -->
<div class="modal fade" id="book">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/booking_create.php" class="form-horizontal" id="book-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

                    <!-- Event token input-->
                    <div class="form-group">
                        <label class="h6" for="approved_token">Approved Token</label>
                        <div class="input-group" id="approved_token">
                            <input type="text" id="approved_token" name="approved_token" class="form-control"/>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Event name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="event">
                            </div>
                        </div>

                        <!-- Organization input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="organization">Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization">
                            </div>
                        </div>      
                    </div>

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <!-- Select venue -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event_type">Event Type</label>
                                <select name="event_type" class="form-select" id="event_type">
                                    <option value="">None</option>
                                    <?php displayOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    
                        <!-- Select venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="select_venue">Select Venue</label>
                                <select name="venue_name" class="form-select" id="select_venue">
                                    <option value="">None</option>
                                    <?php displayVenueOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Equipments multiple select -->
                    <div class="form-group">
                        <label class="h6" for="equipments">Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                            <option value="">None</option>
                                <?php displayEquipmentOptions($pdo) ?>
                            </select>
                        </select>
                    </div>

                    <!-- Date started datetime -->
                    <div class="form-group">
                        <label class="h6" for="event-start">Event Started</label>
                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_started" name="event_started" type="datetime-local" id="event-start" class="form-control" data-td-target="#event_started"/>
                        </div>
                    </div>

                    <!-- Event ended -->
                    <div class="form-group">
                        <label class="h6" for="event-end">Event Ended</label>
                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_ended" name="event_ended" type="datetime-local" id="event-end" class="form-control" data-td-target="#event_ended"/>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="book-form">book</button>
            </div>
        </div>
    </div>
</div>




