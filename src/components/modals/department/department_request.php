<!-- Department event request form -->
<div class="modal fade" id="request">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/department_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

                    <div class="row">
                        <!-- Event Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label>Event Name</label>
                                <input type="text" name="event" class="form-control" id="event">
                            </div>
                        </div>

                        <!-- Organization -->
                        <div class="col">
                            <div class="mb-2">
                                <label>Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization">
                            </div>
                        </div>      
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label>Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <div class="row">
                        <!-- Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label> Event Type</label>
                                <select name="event_type" class="form-select" id="event_type">
                                        <option value="">None</option>
                                        <!-- displayEventTypesOptions -->
                                </select>
                            </div>
                        </div>
                    
                        <!-- Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label> Select Venue</label>
                                <select name="venue" class="form-select" id="venue">
                                    <option value="">None</option>
                                    <!-- Iterate venue name -->
                                    <?php foreach (displayVenueNames($pdo) as $venue): ?>
                                        <option value="<?= htmlspecialchars(ucfirst($venue['venue_name'])) ?>"><?= htmlspecialchars(ucfirst($venue['venue_name'])) ?></option>;
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Equipments multiple select -->
                    <div class="form-group">
                        <label> Equipments</label>
                        <select class="select2bs4" multiple="multiple" id="equipments" >
                            <option>Test 1</option>
                            <option>Test 2</option>
                            <option>Test 3</option>
                            <option>Test 4</option>
                            <option>Test 5</option>
                            <option>Test 6</option>
                            <option>Test 7</option>
                        </select>
                    </div>

                    <!-- Event started -->
                    <div class="form-group">
                        <label> Event Started</label>
                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_started" name="event_started" type="datetime-local" class="form-control" data-td-target="#event_started"/>
                        </div>
                    </div>

                    <!-- Event ended -->
                    <div class="form-group">
                        <label> Event Ended</label>
                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_ended" name="event_ended" type="datetime-local" class="form-control" data-td-target="#event_ended"/>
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