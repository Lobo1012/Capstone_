<div class="modal fade" id="edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Event</b></h4>
            </div>

            <div class="modal-body">
                <form action="positions_edit.php" class="form-horizontal" id="event-edit" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Event name -->
                    <div class="form-group">
                        <label for="edit_event" class="col-sm-3 control-label">Event Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="edit_eventname" name="eventname">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="edit_description" class="col-sm-3 control-label">Description</label>
                        <div class="col-sm-12">
                            <textarea type="text" class="form-control" id="edit_desc" name="desc"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="event-edit">Update</button>
            </div>
        </div>
    </div>
</div>