
<!-- Customer account edit -->
<div class="modal fade" id="editVenuemodal" tabindex="-1" role="dialog" aria-labelledby="editVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editVenue"> Edit Venue Data </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="venue_id" id="editVenue_id">

                    <!-- Venue name -->
                    <div class="form-group">
                        <label> Venue Name </label>
                        <input type="text" name="venue_name" id="editVenue_name" class="form-control" placeholder="Enter Venue Name">
                    </div>
                    
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>