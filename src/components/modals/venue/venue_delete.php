<!-- Delete Venue-->
<div class="modal fade" id="deleteVenuemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteVenue"><b>Delete Venue</b></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_delete.php" id="venue_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                </form>

                <h5 class="bold description"> Do you want to delete this venue?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Delete button -->
                <button name="deleteVenue" class="btn btn-danger btn-sm" form="venue_delete">Delete</button>
            </div>
        </div>
    </div>
</div>