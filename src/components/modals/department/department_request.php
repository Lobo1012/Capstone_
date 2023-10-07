<!-- Department event request form -->
<div class="modal fade" id="request">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Request new</b></h4>
            </div>
            <div class="modal-body">
                <form action="../components/core/admin/approval/approval_create.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">
                    <!-- Organization -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label for="organization" class="col-sm-3 control-label">Organization</label>
                            <input type="text" name="organization" class="form-control" id="organization">
                        </div>
                    </div>
                    <!-- Venue -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label for="venue" class="col-sm-3 control-label">Select Venue</label>
                            <select name="venue" class="form-select" id="venue">
                                <option value="">None</option>
                                <?php                                
                                    function fetchVenueResult($pdo) {
                                        foreach (displayVenueNames($pdo) as $venue) {
                                            echo "<option value=\"" . ucfirst($venue['venue_name']) . "\">" . ucfirst($venue['venue_name']) . "</option>";
                                        }
                                    }

                                    fetchVenueResult($pdo);
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- Purpose -->
                    <div class="form-group">
                        <div class="col-sm-12">
                            <label for="purpose" class="col-sm-3 control-label">Purpose</label>
                            <input type="text" name="purpose" class="form-control" id="purpose">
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