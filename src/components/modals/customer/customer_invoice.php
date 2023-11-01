<!-- Customer event request form -->
<div class="modal fade" id="invoice">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

                    <div class="row">
                        <!-- Event Name input -->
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

                    <!-- Description input -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <!-- Equipment select -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="equipment">Multiple</label>
                                <select multiple data-placeholder="Choose equipment" data-allow-clear="1" id="equipment">
                                    <option>Alabama</option>
                                    <option>Alaska</option>
                                    <option>California</option>
                                    <option>Delaware</option>
                                    <option>Tennessee</option>
                                    <option>Texas</option>
                                    <option>Washington</option>
                                </select>
                            </div>
                        </div>
                                
                        <!-- Price input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="price">Price</label>
                                <input type="text" name="event_name" class="form-control" id="price">
                            </div>
                        </div>
                    </div>

                    <!-- Date started -->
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
                <!-- Request button -->
                <button class="btn btn-primary btn-sm" form="request-form">Request</button>
            </div>
        </div>
    </div>
</div>