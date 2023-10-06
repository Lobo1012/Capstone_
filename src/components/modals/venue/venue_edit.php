<div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="EditVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditVenue"> Edit Venue Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" id="venue_edit" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="venue_id" id="venue_id">
                    <!-- Venue name -->
                    <div class="form-group">
                        <label> Venue Name </label>
                        <input type="text" name="venue_name" id="venue_name" class="form-control" placeholder="Enter Venue Name">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary" form="venue_edit">Update Venue</button>
            </div>
        </div>
    </div>
</div>