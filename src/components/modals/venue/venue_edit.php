<!--Edit Venue -->
<div class="modal fade" id="editVenuemodal" tabindex="-1" role="dialog" aria-labelledby="editVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editVenue"><b>Edit Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" id="edit-form" method="POST" enctype="multipart/form-data">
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

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="venueDescription">Description</label>
                        <textarea type="text" name="description" class="form-control" id="venueDescription"></textarea>
                    </div>

                    <!-- Venue photo file -->
                    <div class="form-group">
                        <label class="h6" for="venue-photo">Venue Photo</label>
                        <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-input" id="venue-photo">
                            <label class="custom-file-label" for="Photo">Select a venue</label>
                        </div>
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