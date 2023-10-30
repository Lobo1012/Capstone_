
<!-- Customer event book form -->
<div class="modal fade" id="book">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book new</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/booking_create.php" class="form-horizontal" id="book-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Approved Toker -->
                    <!-- Event started -->
                    <div class="form-group">
                        <label class="h6"> Approved Token</label>
                        <div class="input-group" id="approved_token">
                            <input type="text" id="approved_toker" name="approved_token" class="form-control"/>
                        </div>
                    </div>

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
                        <label class="h6"> Description</label>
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
                                <label class="h6">Select Venue</label>
                                <select name="venue_name" class="form-select" id="venue">
                                    <option value="">None</option>
                                    <?php displayVenueOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Equipments Multiple Select -->
                    <div class="form-group">
                    <div class="form-group">
                        <label class="h6">Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments" >
                            <option value="">None</option>
                                <?php displayEquipmentOptions($pdo) ?>
                            </select>
                        </select>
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




