<!-- Admin form profile modal -->
<div class="modal fade" id="admin">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Admin profile</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/profile/admin_profile.php" class="form-horizontal" id="profile-form" method="POST" autocomplete="on" enctype="multipart/form-data">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id">

                    <!-- Username input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="username-profile">Username</label>
                                <input type="text" name="username" class="form-control" id="username-profile">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Email input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email-profile">Email</label>
                                <input type="email" name="email" class="form-control" id="email-profile">
                            </div>
                        </div>

                        <!-- Phone number input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone-profile">Phone number</label>
                                <input type="number" name="phone" class="form-control" id="phone-profile" maxlength="11">
                            </div>
                        </div>
                    </div>

                    <!-- Profile photo file -->
                    <div class="form-group">
                        <label class="h6" for="photo-profile">Profile photo</label>
                        <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-input" id="admin-photo">
                            <label class="custom-file-label" for="Photo">Select a photo</label>
                        </div>
                        <div id="preview-container-admin" class="preview-container"></div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="profile-form">Update</button>
            </div>
        </div>
    </div>
</div>