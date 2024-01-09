<!-- Department form profile modal -->
<div class="modal fade" id="department">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>My Profile</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/profile/department_profile.php" class="form-horizontal" id="profile-form" method="POST" autocomplete="on" enctype="multipart/form-data">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id">

                    <div class="row">
                        <!-- First name input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname-profile">First name</label>
                                <input type="text" name="firstname" class="form-control" id="firstname-profile">
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname-profile">Last name</label>
                                <input type="text" name="lastname" class="form-control" id="lastname-profile">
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
                                <input type="number" name="phone" class="form-control" id="phone-profile">
                            </div>
                        </div>
                    </div>

                    <!-- Department input -->
                    <div class="form-group">
                        <label class="h6" for="department-profile">Department</label>
                        <input type="text" name="department" class="form-control" id="department-profile">
                    </div>

                    <!-- Profile photo file -->
                    <div class="form-group">
                        <label class="h6" for="photo-profile">Profile photo</label>
                            <div class="custom-file">
                                <input type="file" name="photo" class="custom-file-input" id="department-photo">
                            <label class="custom-file-label" for="photo">Select a photo</label>
                        </div>
                        <div id="preview-container-department" class="preview-container"></div>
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