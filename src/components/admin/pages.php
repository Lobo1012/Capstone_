<!-- Customize page header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customize Page</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <p class="small"><a href="../admin/home.php">Home</p></a>
                    </li>
                    <li class="breadcrumb-item">
                        <p class="small"><i class="bi bi-chevron-right"></i></p>
                    </li>
                    <li class="breadcrumb-item active">
                        <p class="small">Customize Page</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Customize page content -->
<section class="content" id="customerProfile">
    <form action="../components/core/admin/page/page_edit.php" class="form-horizontal h6" method="post"
        enctype="multipart/form-data">
        <div class="container-fluid">
            <div class="row gutters">
                <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                    <div class="card shadow rounded-lg">
                        <div class="card-body">
                            <div class="account-settings">
                                <div class="user-profile">
                                    <div class="user-avatar">
                                        <?php if ($page_photo !== 'N/A'): ?>
                                            <img src="../../src/uploads/brand/<?= 1 . '/' . htmlspecialchars($page_photo) ?>" class="img-fluid img-thumbnail img-circle" alt="brand" id="logo-image">
                                        <?php else: ?>
                                            <img src="../assets/image/profile.jpg" class="brand-image img-circle elevation-3" style="opacity: .8" alt="brand" id="logo-image">
                                        <?php endif; ?>
                                    </div>
                                    <!-- Brand logo file -->
                                    <label for="logo" class="file-upload btn btn-primary btn-sm shadow">
                                        <i class="bi bi-cloud-arrow-up-fill"></i> Select a Logo
                                        <input type="file" name="logo" id="logo">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="card shadow h-100 rounded-lg">
                        <div class="card-body">
                            <div class="form-group row">
                                <h4 class="text-primary">Customize Page</h4>
                            </div>
                            <hr>
                            <!-- Brand name input -->
                            <div class="form-group row">
                                <label for="brand-name" class="col-sm-2 col-form-label">Brand Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="brand-name" class="form-control" id="brand-name" 
                                        value="<?= htmlspecialchars($page_brand) ?>">
                                </div>
                            </div>

                            <!-- Brand title input -->
                            <div class="form-group row">
                                <label for="title" class="col-sm-2 col-form-label">Title</label>
                                <div class="col-sm-10">
                                    <input type="text" name="title" class="form-control" id="title"
                                        value="<?= htmlspecialchars($page_title) ?>">
                                </div>
                            </div>

                            <!-- Brand hero input -->
                            <div class="form-group row">
                                <label for="hero" class="col-sm-2 col-form-label">Hero</label>
                                <div class="col-sm-10">
                                    <input type="text" name="hero" class="form-control" id="hero"
                                        value="<?= htmlspecialchars($page_hero) ?>">
                                </div>
                            </div>

                            <!-- Brand about input -->
                            <div class="form-group row">
                                <label for="about" class="col-sm-2 col-form-label">About</label>
                                <div class="col-sm-10">
                                    <textarea id="about" name="about" rows="6"
                                        class="form-control"><?= htmlspecialchars($page_about) ?></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Photo A -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="about-photo-a">About Photo A</label>
                                        <div class="custom-file">
                                            <input type="file" name="about-photo-a" class="custom-file-input"
                                                id="main-photo">
                                            <label class="custom-file-label" for="Photo">Select a photo</label>
                                        </div>
                                        <div id="preview-container-1" class="preview-container"></div>
                                    </div>
                                </div>

                                <!-- Photo B -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="about-photo-b">About Photo B</label>
                                        <div class="custom-file">
                                            <input type="file" name="about-photo-b" class="custom-file-input"
                                                id="photo-1">
                                            <label class="custom-file-label" for="Photo">Select a photo</label>
                                        </div>
                                        <div id="preview-container-2" class="preview-container"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Update button -->
                            <div class="text-center mt-2 mb-2">
                                <button type="submit" class="btn btn-block btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>