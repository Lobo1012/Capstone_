<!-- Department event request form -->
<div class="modal fade" id="request">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/department_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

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

                    <div class="row">
                        <!-- Select event type -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="event_type">Event Type</label>
                                <select name="event_type" class="form-select" id="event_type">
                                    <option value="">None</option>
                                    <?= displayEventTypeOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    
                        <!-- Select Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venue">Select Venue</label>
                                <select name="venue_name" class="form-select" id="venue">
                                    <option value="">None</option>
                                    <?= displayVenueOptions($pdo) ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Event start datetime -->
                    <div class="form-group">
                        <label class="h6" for="event-start">Event Started</label>
                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_started" name="event_started" type="datetime-local" id="event-start" class="form-control" data-td-target="#event_started"/>
                        </div>
                    </div>

                    <!-- Event end datetime -->
                    <div class="form-group">
                        <label class="h6" for="event-end">Event Ended</label>
                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                            <input id="event_ended" name="event_ended" type="datetime-local" id="event-end" class="form-control" data-td-target="#event_ended"/>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="h6" for="equipments">Select Equipments</label>
                        <select class="select2bs4" name="equipments[]" multiple="multiple" id="equipments">
                            <?= displayEquipmentOptions($pdo) ?>
                        </select>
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