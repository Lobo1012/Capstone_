<!-- Customer profile header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>My Account</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="../customer/home.php">Home</a></li>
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
                <label for="fileUpload" class="file-upload btn btn-primary btn-sm shadow">
                  <i class="bi bi-cloud-arrow-up-fill"></i>Upload photo<input id="fileUpload" type="file">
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
                  <label for="fname">First Name</label>
                  <input type="text" class="form-control" name="firstname" id="fname" value="<?= $_SESSION['customer_fname'] ?>" required>
                </div>
              </div>

              <!--Last name  -->
              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="lname">Last Name</label>
                  <input type="text" class="form-control" name="lastname" id="lname" value="<?= $_SESSION['customer_lname'] ?>" required>
                </div>
              </div>

              <!-- Email -->
              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" name="email" id="email" value="<?= $_SESSION['customer_email'] ?>" required>
                </div>
              </div>

              <!-- Phone number -->
              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="phone">Phone number</label>
                  <input type="number" class="form-control" name="phone" id="phone" value="<?= $_SESSION['customer_contact'] ?>" required>
                </div>
              </div>

              <!-- Address -->
              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Address</label>
                  <input type="text" class="form-control" name="address" id="address" value="<?= $_SESSION['customer_address'] ?>" required>
                </div>
              </div>

              <!-- old password -->
              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="old_password">Enter old-password</label>
                  <input type="password" class="form-control" name="old-password" id="old_password" required>
                </div>
              </div>

              <!-- new password -->
              <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="form-group">
                  <label for="new-password">Enter new-password</label>
                  <input type="password" class="form-control" name="new-password" id="new-password" required>
                </div>
              </div>
            </div>

            <div class="row gutters">
              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="text-right">
                  <!-- Cancel button -->
                  <button type="button" id="submit" class="btn btn-default btn-sm">Cancel</button>
                  <!-- Update button -->
                  <button type="button" id="submit" class="btn btn-primary btn-sm update_profile">Update</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>