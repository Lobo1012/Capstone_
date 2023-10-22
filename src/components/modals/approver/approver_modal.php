
<!-- Approver account edit -->
<div class="modal fade" id="editApprover" tabindex="-1" role="dialog" aria-labelledby="EditApprover" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="EditApprover"> Edit Approver Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/approvers/approver_edit.php" method="POST">
                    <!-- Hiddent ID -->
                    <input type="hidden" name="id" class="id">

                    <!-- First name -->
                    <div class="form-group">
                        <label> First Name </label>
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter First Name">
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label> Last Name </label>
                        <input type="text" name="lname" id="lname" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label> Email </label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label> Contact Number</label>
                            <input type="text" name="contact" id="contact" maxlength="11" class="form-control" placeholder="Enter Phone Number">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <!-- Close button -->
                        <button class="btn btn-default btn-sm" data-dismiss="modal"> Close</button>
                        <!-- Update button -->
                        <button class="btn btn-primary btn-sm"> Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    

<!-- Approver account Display -->
<div class="modal fade" id="displayApprover">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Display Approver Data </h4>
            </div>

            <!-- Details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">First Name</dt>
                        <dd id="display_fname" class="fw-bold fs-4"></dd>
                        <hr>
                        <dt class="text-muted">Last Name</dt>
                        <dd id="display_lname"></dd>
                        <hr>
                        <dt class="text-muted">Email</dt>
                        <dd id="display_email"></dd>
                        <hr>
                        <dt class="text-muted">Contact Number</dt>
                        <dd id="display_contact"></dd>
                        <hr>
                        <dt class="text-muted">Role</dt>
                        <dd id="display_role"></dd>
                        <hr>
                        <dt class="text-muted">Status</dt>
                        <dd id="display_status"></dd>
                    </dl>
                </div>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Approver account delete -->
<div class="modal fade" id="deleteApprovermodal" tabindex="-1" role="dialog" aria-labelledby="DeleteApprover"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteApprover"> Delete Approver Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/approvers/approver_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" value="<?= $approver['approver_id'] ?>">
                    <input type="hidden" name="first-name" value="<?= $approver['first_name'] ?>">
                    <input type="hidden" name="last-name" value="<?= $approver['last_name'] ?>">
                    <input type="hidden" name="email" value="<?= $approver['email'] ?>">
                    <input type="hidden" name="phone" value="<?= $approver['phone'] ?>">
                    <input type="hidden" name="password" value="<?= $approver['password'] ?>">
                    <input type="hidden" name="status" value="<?= $approver['status'] = 'inactive' ?>">
                    
                    <h4> Do you want to delete this data? </h4>
                </div>
                
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-secondary btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Yes Button -->
                    <button class="btn btn-danger btn-sm"> Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Approver account register -->
<div class="modal fade" id="addApprover" tabindex="-1" role="dialog" aria-labelledby="AddApprover" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddApprover"> Register Approver Account </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/approver/approver_register.php" id="register-form" method="post" autocomplete="on">
                    <div class="row">
                        <!-- First Name Input-->
                        <div class="col">
                            <div class="mb-2">
                                <label for="firstname"> Firstname</label>
                                <input type="text" class="form-control" name="register-firstname" id="firstname">
                            </div>
                        </div>

                        <!-- Last Name Input -->
                        <div class="col">
                            <div class="mb-2">
                                <label for="lastname"> Lastname</label>
                                <input type="text" class="form-control" name="register-lastname" id="lastname">
                            </div>
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div class="mb-2">
                        <label for="email"> Email</label>
                        <input type="email" class="form-control" name="register-email" id="email">
                    </div>

                    <!-- Phone Input -->
                    <div class="mb-2">
                        <label for="phone"> Contact Number</label>
                        <input type="number" class="form-control" name="register-phone" id="phone" maxlength="11">
                    </div>

                    <!-- Password Input -->
                    <div class="mb-2">
                        <label for="password"> Password</label>
                        <input type="password" class="form-control" name="register-password" id="password">
                    </div>

                    <!-- Show Password Checkbox-->
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <div class="icheck-primary">
                                <input type="checkbox" id="toggle-password" onclick="togglePassword()">
                                <label for="toggle-password"> Show password</label>
                            </div>
                        </div>
                    </div>

                    <!-- Register button -->
                    <div class="text-center mt-2 mb-3">
                        <button class="btn btn-block btn-primary">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>        