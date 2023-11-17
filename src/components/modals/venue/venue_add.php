<!-- Add venue -->
<div class="modal fade" id="addVenuemodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddVenue"><b>Add Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_create.php" id="venue_create" method="POST" enctype="multipart/form-data">
                    <!-- Venue name input-->
                    <div class="form-group">
                        <label class="h6" for="venue_name">Venue Name</label>
                        <input type="text" name="venue_name" class="form-control" id="venue_name" required>
                    </div>

                    <!-- Price/hour input -->
                    <div class="form-group">
                        <label class="h6" for="venue_price">Price Per Hour</label>
                        <input type="number" name="price" class="form-control" id="venue_price" required>
                    </div>

                    <!-- Description textarea -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <textarea type="text" name="description" class="form-control" id="description"></textarea>
                    </div>

                    <!-- Venue photo file -->
                    <div class="form-group">
                        <label class="h6" for="venue-photo">Venue Photo</label>
                        <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-input" id="venue-photo" required>
                            <label class="custom-file-label" for="Photo">Select a venue</label>
                        </div>
                    </div>
                </form>               
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="addVenue" class="btn btn-primary btn-sm" form="venue_create">Create</button>
            </div>
        </div>
    </div>
</div>