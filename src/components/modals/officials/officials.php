<!-- Payment Info -->
<div class="modal fade" id="officialsmodal" tabindex="-1" role="dialog" aria-labelledby="AddVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddVenue"><b>Officials</b></h4>
            </div>

            <div class="modal-body">
                <form action="#" id="venue_create" method="POST" enctype="multipart/form-data">
                    <!-- IGP -->
                    <div class="mb-2">
                        <label class="h6" for="igp">IGP</label>
                        <input type="text" name="igp" class="form-control" id="igp" required>
                    </div>

                    <!-- Campus director -->
                    <div class="mb-2">
                        <label class="h6" for="campus_director">Campus director</label>
                        <input type="text" name="campus_director" class="form-control" id="campus_director" required>
                    </div>

                    <!-- Recommending Approval -->
                    <div class="mb-2">
                        <label class="h6" for="recommending_approval">Recommending Approval</label>
                        <input type="text" name="recommending_approval" class="form-control" id="recommending_approval" required>
                    </div>
                </div>
            </form>            
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="updateOfficials" class="btn btn-primary btn-sm" form="officials">Update</button>
            </div>
        </div>
    </div>
</div>