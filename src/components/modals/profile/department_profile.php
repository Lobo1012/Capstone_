<!-- Customer event request form -->
<div class="modal fade" id="department">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>My Profile</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden Id -->
                    <input type="hidden" class="id" name="id">

                    <div class="row">
                        <!-- First name input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="firstname">First Name</label>
                                <input type="text" name="firstname" class="form-control" id="firstname">
                            </div>
                        </div>

                        <!-- Last name input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="lastname">Last Name</label>
                                <input type="text" name="lastname" class="form-control" id="lastname">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Email input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email">Email</label>
                                <input type="email" name="email" class="form-control" id="email">
                            </div>
                        </div>

                        <!-- Phone number input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone">Phone Number</label>
                                <input type="number" name="phone" class="form-control" id="phone">
                            </div>
                        </div>
                    </div>

                    <!-- Address input -->
                    <div class="form-group">
                        <label class="h6" for="address">Address</label>
                        <input type="text" name="address" id="address" class="form-control">
                    </div>

                    <!-- Profile photo file -->
                    <div class="form-group">
                        <label class="h6" for="customFile">Profile Photo</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                    </div>
                        
                    <div class="row">
                        <!-- Old password input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="old_pass">Old Password</label>
                                <input type="text" name="old_pass" class="form-control" id="old_pass">
                            </div>
                        </div>

                        <!-- New password input-->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="new_pass">New Password</label>
                                <input type="text" name="new_pass" class="form-control" id="new_pass">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Request button -->
                <button class="btn btn-primary btn-sm" form="request-form">Update</button>
            </div>
        </div>
    </div>
</div>