<!-- Edit Admin Account Modal -->
<div class="modal fade" id="admin-edit-modal" tabindex="-1" role="dialog" aria-labelledby="admin-edit" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-edit"><b>Edit Admin Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/admin/admin_edit.php" id="edit-form" method="POST">
                    <!-- Id -->
                    <input type="hidden" name="id" class="id">

                    <div class="row">
                        <!-- First Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="first-name-edit">First Name</label>
                                <input type="text" name="first-name" id="first-name-edit" class="form-control">
                            </div>
                        </div>

                        <!-- Middle Initial -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="middle-initial-edit">M. I.</label>
                                <input type="text" name="middle-initial" id="middle-initial-edit" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- last Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="last-name-edit">Last Name</label>
                                <input type="text" name="last-name" id="last-name-edit" class="form-control">
                            </div>
                        </div>

                        <!-- Username -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="username-edit">Username</label>
                                <input type="text" name="username" id="username-edit" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="h6" for="email-edit">Email</label>
                        <input type="text" name="email" id="email-edit" class="form-control">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label class="h6" for="phone-edit">Phone Number</label>
                        <input type="text" name="phone" id="phone-edit" class="form-control">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>