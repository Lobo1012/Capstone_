<!-- Customer profile header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Account</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="home.php">Home</a></li>

                    <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>

                    <li class="breadcrumb-item active">My Account</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<!-- Customer profile content -->
<section class="content" id="customerProfile">
    <div class="container-fluid">
        <div class="row gutters">
            <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                <div class="card shadow h-100 rounded-lg">
                    <div class="card-body">
                        <div class="account-settings">
                            <div class="user-profile">
                                <div class="user-avatar">
                                    <img src="../assets/image/4.png" class="avatar-img rounded-circle"
                                        alt="Maxwell Admin">
                                </div>
                                <label for="fileUpload" class="file-upload btn btn-primary btn-sm shadow"><i
                                        class="bi bi-cloud-arrow-up-fill"></i> Upload photo
                                    <input id="fileUpload" type="file">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                <div class="card shadow h-100 rounded-lg">
                    <div class="card-body">
                        <div class="row gutters">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <h6 class="mb-3 text-primary">Personal Details</h6>
                            </div>

                            <!-- First name -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="fname">Firstname</label>
                                    <input type="text" class="form-control" id="fname"
                                        value="<?= $_SESSION['admin_fname'] ?>" required>
                                </div>
                            </div>

                            <!--Last name  -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label>Lastname</label>
                                    <input type="text" class="form-control" id="lname"
                                        value="<?= $_SESSION['admin_lname'] ?>" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" id="email"
                                        value="<?= $_SESSION['admin_email'] ?>" required>
                                </div>
                            </div>

                            <!-- Phone number -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label>Phone number</label>
                                    <input type="number" class="form-control" id="number"
                                        value="<?= $_SESSION['admin_contact'] ?>" required>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label>Address</label>
                            <input type="name" class="form-control" id="Address">
                        </div>

                        <div class="row gutters">
                            <!-- old password -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label>Enter old-password</label>
                                    <input type="password" class="form-control" id="new_password" required>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <!-- new password -->
                                <div class="form-group">
                                    <label>Enter new-password</label>
                                    <input type="password" class="form-control" id="rpassword" required>
                                </div>
                            </div>
                        </div>

                        <div class="row gutters">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="text-right">
                                    <!-- Cancel button -->
                                    <button type="button" id="submit" name="submit"
                                        class="btn btn-default btn-sm">Cancel</button>
                                    <!-- Update button -->
                                    <button type="button" id="submit" name="submit"
                                        class="btn btn-primary btn-sm update_profile">Update</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>