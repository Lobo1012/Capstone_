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

                    <!-- Organization -->
                    <div class="form-group">
                        <label> Organization</label>
                            <input type="text" name="organization" class="form-control" id="organization">
                        </div>

                    <!-- Venue -->
                    <div class="form-group">
                        <label> Event Type</label>
                            <select name="event_type" class="form-select" id="event_type">
                                <option value="">None</option>
                                <?php displayVenueOptions($pdo) ?>
                            </select>
                        </div>
                    
                    <!-- Venue -->
                    <div class="form-group">
                        <label> Select Venue</label>
                            <select name="venue" class="form-select" id="venue">
                                <option value="">None</option>
                                <?php displayVenueOptions($pdo) ?>
                            </select>
                        </div>
                    </div>
            
                <div class="modal-footer">
                    <!-- Close button -->
                    <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                    <!-- Request button -->
                    <button class="btn btn-primary btn-sm" form="request-form">Request</button>
                </div>
            </form>
        </div>
    </div>
</div>