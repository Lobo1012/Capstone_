
<!-- Customer event book form -->
<div class="modal fade" id="book">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book new</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/booking_create.php" class="form-horizontal" id="book-form" method="POST" autocomplete="on">
                <input type="hidden" class="id" name="id">
                    <!-- Approve Token -->
                        <div class="col">
                            <div class="mb-2">
                                <label> Enter Approved Token</label>
                                <input type="text" name="approve_token" class="form-control" id="approve_token" >
                            </div>
                        </div>

                        
                </form>
            </div>
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="book-form">book</button>
            </div>

        </div>
    </div>
</div>




