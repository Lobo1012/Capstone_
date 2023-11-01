<!-- Delete Venue-->
<div class="modal fade" id="deleteVenuemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteVenue"><b>Delete Venue</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/venue/venue_delete.php" id="venue_delete" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="delete-id" class="id">
                </form>

                <h5 class="bold description">Are you sure you want to delete <span id="venue_name_"></span>?</h5>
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