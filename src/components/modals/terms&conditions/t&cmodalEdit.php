<!-- Add customer terms -->
<div class="modal fade" id="addTermsModal" tabindex="-1" role="dialog" aria-labelledby="AddTermsCard"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddTermsCard"><b>Add Terms & Condition</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/terms_and_conditions/customer_terms_create.php" id="add-customer-terms" method="POST">
                    <!-- Title -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="title">Title</label>
                                <input type="text" name="title" class="form-control" id='title'>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <div class="mb-2">
                            <textarea type="text" name="description" class="form-control mt-2" id="description" rows="6" placeholder="Up to 1,000 characters."></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Submit Button -->
                <button class="btn btn-primary btn-sm" form="add-customer-terms">Submit</button>
            </div>
        </div>
    </div>
</div>

<!-- Update customer terms -->
<div class="modal fade" id="displayEditTermsModal" tabindex="-1" role="dialog" aria-labelledby="AddTermsCard"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="AddTermsCard"><b>Edit Terms & Condition</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/terms_and_conditions/customer_terms_edit.php" id="editTermsForm" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id">

                    <!-- Title -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="title">Title</label>
                                <input type="text" name="title" class="form-control term_title" id='title' >
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="h6" for="description">Description</label>
                        <div class="mb-2">
                            <textarea type="text" name="description" class="form-control mt-2 term_description" rows="6" id='description' ></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update Button -->
                <button class="btn btn-primary btn-sm" form="editTermsForm">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete customer terms -->
<div class="modal fade" id="deleteTermsModal" tabindex="-1" role="dialog" aria-labelledby="DeleteVenue" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="DeleteVenue"><b>Confirm delete term and condition</b></h4>
            </div>

            <div class="modal-body">
                <form action="./components/core/admin/terms_and_conditions/customer_terms_delete.php" id="venue_delete" method="POST">
                    <input type="text" name="id" class="id">
                </form>
                <h5 class="bold description">Are you sure you want to delete this term and condition?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Delete button -->
                <button class="btn btn-danger btn-sm" form="venue_delete">Delete</button>
            </div>
        </div>
    </div>
</div>