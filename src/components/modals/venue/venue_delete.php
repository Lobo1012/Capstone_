<div class="modal fade" id="deleteVenuemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteVenue"> Delete Venue Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_delete.php" id="venue_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" id="deleteVenue_id">
                    <h4> Do you want to Delete this Venue? </h4>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal"> NO </button>
                <!-- Delete button -->
                <button name="deleteVenue" class="btn btn-danger btn-sm" form="venue_delete"> Yes! Delete it. </button>
            </div>
        </div>
    </div>
</div>