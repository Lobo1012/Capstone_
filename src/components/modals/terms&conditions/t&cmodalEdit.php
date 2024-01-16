<!-- Cancelled customer booking-->
<div class="modal fade" id="displayEditTermsModal" tabindex="-1" role="dialog" aria-labelledby="AddTermsCard"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddTermsCard"><b>Edit Terms & Condition</b></h4>
            </div>

            <div class="modal-body">

                <form action="../components/core/admin/booking/customer_booking/admin/cancel_booking.php"
                    id="editTermsForm" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id" >
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="title">Title</label>
                                <input type="text" name="title" class="form-control term_title" id='title' >
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <div class="mb-2">
                            <textarea type="text" name="description" class="form-control mt-2 term_description" id='description' ></textarea>
                    </div>
                </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="editTermsForm">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Cancelled customer booking-->
<div class="modal fade" id="addTermsModal" tabindex="-1" role="dialog" aria-labelledby="AddTermsCard"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddTermsCard"><b>Add Terms & Condition</b></h4>
            </div>

            <div class="modal-body">

                <form action="../components/core/admin/booking/customer_booking/admin/cancel_booking.php"
                    id="addTermsForm" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id" >
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="title">Title</label>
                                <input type="text" name="title" class="form-control" id='title'>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <div class="mb-2">
                            <textarea type="text" name="description" class="form-control mt-2" id='description' ></textarea>
                    </div>
                </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="addTermsForm">Submit</button>
            </div>
        </div>
    </div>
</div>