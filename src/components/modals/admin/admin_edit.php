<!-- Admin account edit -->
<div class="modal fade" id="admin-edit-modal" tabindex="-1" role="dialog" aria-labelledby="admin-edit" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-edit"><b>Edit Admin Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/admin/admin_edit.php" id="edit-form" method="POST">
                    <!-- Hiddent Id -->
                    <input type="hidden" name="id" class="id">

                    <!-- Username input -->
                    <div class="form-group">
                        <label class="h6" for="username">Username</label>
                        <input type="text" name="username" id="_username" class="form-control" placeholder="Enter Username">
                    </div>

                    <!-- Email input -->
                    <div class="form-group">
                        <label class="h6" for="email">Email</label>
                        <input type="text" name="email" id="_email" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone number input -->
                    <div class="form-group">
                        <label class="h6" for="phone">Contact Number</label>
                        <input type="text" name="phone" id="_phone" maxlength="11" class="form-control" placeholder="Enter Phone Number">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>