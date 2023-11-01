<!--Edit Venue -->
<div class="modal fade" id="editVenuemodal" tabindex="-1" role="dialog" aria-labelledby="editVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editVenue"><b>Edit Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" id="edit-form" method="POST">
                    <!-- Hiddent Id -->
                    <input type="hidden" name="venue_id" class="id">
                    
                    <!-- Venue name input -->
                    <div class="form-group">
                        <label class="h6" for="venueName">Venue</label>
                        <input type="text" name="venue_name" id="venueName" class="form-control">
                    </div>

                    <!-- Price/hour input -->
                    <div class="form-group">
                        <label class="h6" for="venuePrice">Price Per Hour</label>
                        <input type="number" name="price" id="venuePrice" class="form-control">
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>