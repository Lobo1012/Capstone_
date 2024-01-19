<!-- Admin Profile Modal -->
<div class="modal fade admin-modal" id="admin">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Admin Profile</b></h4>
            </div>

            <?php if ($_SESSION['admin_id'] === 1): ?>
                <div class="modal-body">
                    <p class="text-muted"><span class="text-danger">*</span> Please enter your real full name, as it will be displayed in system-generated reports.</p>
                </div>
            <?php endif; ?>

            <div class="modal-body">
                <form action="../components/core/admin/profile/admin_profile.php" class="form-horizontal" id="profile-form" method="POST" autocomplete="on" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Profile photo on the left -->
                        <div class="col-md-6 text-center">
                            <div class="user-profile" style="cursor: pointer;" onclick="triggerFileInput('admin-modal')">
                                <div class="user-avatar" style="width: 220px; height: 220px; overflow: hidden; position: relative; border-radius: 50%; margin: auto;">
                                    <?php if ($admin && $admin['photo'] !== 'N/A'): ?>
                                        <img src="../../src/uploads/admin/<?= htmlspecialchars(strval($admin['admin_id'])) . '/' . htmlspecialchars($admin['photo']) ?>" class="img-fluid img-thumbnail img-circle profile-image" alt="Profile" style="width: 100%; height: 100%;">
                                    <?php else: ?>
                                        <img src="../../src/assets/image/profile.jpg" class="img-fluid img-thumbnail img-circle profile-image" style="opacity: .8; width: 100%; height: 100%;" alt="brand">
                                    <?php endif; ?>
                                    
                                    <!-- Camera icon -->
                                    <label for="photo" class="file-upload text-light" style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%);">
                                        <i class="bi bi-camera-fill"></i>
                                        <input type="file" name="photo" class="photo-input" onchange="displaySelectedImage('admin-modal')" style="display: none;">
                                    </label>
                                </div>
                                <p class="text-muted mt-2">Upload photo by clicking profile picture.</p>
                            </div>
                        </div>

                        <!-- Input fields on the right -->
                        <div class="col-md-6">
                            <!-- Id -->
                            <input type="hidden" name="id" class="id">

                            <div class="mb-3 row">
                                <!-- First Name -->
                                <div class="col-md-6">
                                    <label class="h6" for="first-name-profile">First Name</label>
                                    <input type="text" name="first-name" class="form-control" id="first-name-profile">
                                </div>

                                <!-- Middle Initial -->
                                <div class="col-md-6">
                                    <label class="h6" for="middle-initial-profile">M. I.</label>
                                    <input type="text" name="middle-initial" class="form-control" id="middle-initial-profile">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <!-- Last Name -->
                                <div class="col-md-6">
                                    <label class="h6" for="last-name-profile">Last Name</label>
                                    <input type="text" name="last-name" class="form-control" id="last-name-profile">
                                </div>

                                <!-- Username -->
                                <div class="col-md-6">
                                    <label class="h6" for="username-profile">Username</label>
                                    <input type="text" name="username" class="form-control" id="username-profile">
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="h6" for="email-profile">Email</label>
                                <input type="email" name="email" class="form-control" id="email-profile">
                            </div>

                            <!-- Phone number -->
                            <div class="mb-3">
                                <label class="h6" for="phone-profile">Phone Number</label>
                                <input type="number" name="phone" class="form-control" id="phone-profile" maxlength="11">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-secondary btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="profile-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>