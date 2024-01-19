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
                                <input type="password" class="form-control password" name="current-pass" id="current-pass" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- New password input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="new-pass">New Password</label>
                                <input type="password" class="form-control password" name="new-pass" id="new-pass" required>
                            </div>
                        </div>

                        <!-- Re-type new password input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="retype-new-pass">Re-type New Password</label>
                                <input type="password" class="form-control password" name="retype-new-pass" id="retype-new-pass" required>
                            </div>
                        </div>
                    </div>

                    <!-- Checkbox Password -->
                    <div class="icheck-primary mt-3">
                        <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                        <label class="form-check-label" for="toggle-password">Show password</label>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Change password button -->
                <button class="btn btn-primary btn-sm" form="change-pass-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>