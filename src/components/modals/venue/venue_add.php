<!-- Add venue -->
<div class="modal fade" id="addVenuemodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddVenue"><b>Add Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_create.php" id="venue_create" method="POST">
                    <!-- Venue name -->
                    <div class="form-group">
                        <label class="h6">Venue Name</label>
                        <input type="text" name="venue_name" id="venue_name" class="form-control">
                    </div>

                    <!-- Price per hour -->
                    <div class="form-group">
                        <label class="h6">Price per hour</label>
                        <input type="number" name="venue_price" id="venue_price" class="form-control">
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