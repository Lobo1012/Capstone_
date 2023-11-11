<!-- Customer event book form -->
<div class="modal fade" id="book">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Book New</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/booking_create.php" class="form-horizontal" id="book-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

                    <!-- Approve token input -->
                    <div class="form-group">
                        <label class="h6" for="approve_token">Enter Approved Token</label>
                        <input type="text" name="approve_token" class="form-control" id="approve_token" required>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="book-form">Book</button>
            </div>
        </div>
    </div>
</div>