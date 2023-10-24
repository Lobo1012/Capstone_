<div class="modal fade" id="delete">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Delete $var?</b></h4>
            </div>

            <div class="modal-body">
                <form class="form-horizontal" id="event-delete" method="POST" action="../dist/js/schedule.js">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">
                    
                    <div class="modal-body">
                        <h5 class="bold description"></h5>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Delete button -->
                <button class="btn btn-danger btn-sm" form="event-delete">Delete</button>
            </div>
        </div>
    </div>
</div>
