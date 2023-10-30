<!-- Customer event request form -->
<div class="modal fade" id="department">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>My Profile</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="id">

                    <!-- Firstname -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Firstname</label>
                                <input type="text" name="firstname" class="form-control" id="firstname">
                            </div>
                        </div>

                        <!-- Lastname -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Lastname</label>
                                <input type="text" name="lastname" class="form-control" id="lastname">
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Email</label>
                                <input type="email" name="email" class="form-control" id="email">
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Phone Number</label>
                                <input type="number" name="phone" class="form-control" id="phone">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label class="h6"> Address</label>
                        <input type="text" name="address" id="address" class="form-control">
                    </div>

                    <!-- Profile Photo -->
                    <div class="form-group">
                        <label class="h6">Profile Photo</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                    </div>
                        
                    <!-- Old Password -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Old Password</label>
                                <input type="text" name="old_pass" class="form-control" id="old_pass">
                            </div>
                        </div>

                        <!-- New Password -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> New Password</label>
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