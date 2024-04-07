<!-- Create Admin Account Modal -->
<div class="modal fade" id="admin-register-modal" tabindex="-1" role="dialog" aria-labelledby="admin-register"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="admin-register"><b>Create Admin Account</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/auth/admin/admin_register.php" id="register-form" method="post" autocomplete="off">
                    <div class="row">
                        <!-- First Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="first-name">First Name</label>
                                <input type="text" class="form-control" name="register-first-name" id="first-name" required>
                            </div>
                        </div>

                        <!-- Middle Initial -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="middle-initial">M. I.</label>
                                <input type="text" class="form-control" name="register-middle-initial" id="middle-initial" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Last Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="last-name">Last Name</label>
                                <input type="text" class="form-control" name="register-last-name" id="last-name" required>
                            </div>
                        </div>
                        
                        <!-- Username -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="username">Username</label>
                                <input type="text" class="form-control" name="register-username" id="username" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Email -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="email">Email</label>
                                <input type="email" class="form-control" name="register-email" id="email" required>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="phone">Phone Number</label>
                                <input type="number" class="form-control" name="register-phone" placeholder="63 +" id="phone" required>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-2">
                        <label class="h6" for="password">Password</label>
                        <input type="password" class="form-control password" name="register-password" id="password" required>
                    </div>

                    <!-- Re-enter Password -->
                    <div class="mb-2">
                        <label class="h6" for="reenter-password">Re-enter Password</label>
                        <input type="password" class="form-control password" name="reenter-password" id="reenter-password" required>
                    </div>

                    <!-- Checkbox Password -->
                    <div class="icheck-primary mt-3">
                        <input type="checkbox" class="show toggle-password form-check-input" id="toggle-password" style="cursor:pointer">
                        <label class="form-check-label" for="toggle-password">Show password</label>
                    </div>
                    
                    <!-- Register Button -->
                    <div class="text-center mt-2 mb-2">
                        <button class="btn btn-block btn-primary">Create Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>