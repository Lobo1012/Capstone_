<!-- Department change password form modal -->
<div class="modal fade" id="departmentChangePass">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Change Password</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/change_password/department_change_pass.php" class="form-horizontal" id="change-pass-form" method="POST" autocomplete="off">
                    <!-- Hidden Id -->
                    <input type="hidden" name="id" class="id">

                    <!-- Old password input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="current-pass">Current Password</label>
                                <div class="input-group">
                                    <input type="password" name="current-pass" class="form-control" id="current-pass" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="bi bi-eye-fill" id="show-password"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- New password input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="new-pass">New Password</label>
                                <div class="input-group">
                                    <input type="password" name="new-pass" class="form-control" id="new-pass" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="bi bi-eye-fill" id="show-new-password"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Re-type new password input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="retype-new-pass">Re-type New Password</label>
                                <div class="input-group">
                                    <input type="password" name="retype-new-pass" class="form-control" id="retype-new-pass" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="bi bi-eye-fill" id="show-retype-new-password"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Change password button -->
                <button class="btn btn-primary btn-sm" form="change-pass-form">Change Password</button>
            </div>
        </div>
    </div>
</div>