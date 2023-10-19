
<!--Edit Venue -->
<div class="modal fade" id="editVenuemodal" tabindex="-1" role="dialog" aria-labelledby="editVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editVenue"> Edit Venue</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_edit.php" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="venue_id" class="id">

                    <!-- Venue name -->
                    <div class="form-group">
                        <label> Venue Name </label>
                            <input type="text" name="venue_name" id="venue_name" class="form-control" placeholder="Enter Venue Name">
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary btn-sm"> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Delete Venue-->
<div class="modal fade" id="deleteVenuemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteVenue"> Delete Venue</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_delete.php" id="venue_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                    <h4> Do you want to delete this venue? </h4>
                </div>
            
                <div class="modal-footer">
                    <!-- Close button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Delete button -->
                    <button name="deleteVenue" class="btn btn-danger btn-sm" form="venue_delete"> Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Add venue -->
<div class="modal fade" id="addVenuemodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddVenue"> Add Venue </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_create.php" id="venue_create" method="POST">
                    <!-- Venue name -->
                    <div class="form-group">
                        <label> Venue Name </label>
                            <input type="text" name="venue_name" id="venue_name" class="form-control" placeholder="Enter Venue Name">
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-details btn-sm" data-dismiss="modal"> Close</button>
                        <!-- Create button -->
                        <button name="addVenue" class="btn btn-primary btn-sm" form="venue_create"> Add Venue</button>
                    </div>
                </form>               
            </div>
        </div>
    </div>

