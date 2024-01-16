<!-- Customize page header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Terms and conditions</h3>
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
                        <p class="small">Terms and conditions</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Customize terms and condition -->
<section class="content">
        <div class="container-fluid">
                    <div class="card shadow h-100 rounded-lg">
                        <div class="card-body">
                            <div class="form-group row">
                                <button type="button" class="btn btn-primary btn-sm" id="addTerms"><i class="bi bi-plus-lg"></i>Add T&C</button>
                            </div>
                            <hr>
                            <!-- Term #1 -->
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <label for="term-1" class="col-sm-2 col-form-label"><?='Title';?></label>
                                    <textarea id="term-1" name="term-1" class="form-control" rows="4" readonly><?= htmlspecialchars($terms['term_1']) ?></textarea>
                                    <!-- Update button -->
                                    <div class="text-center mt-2 mb-2">
                                        <button class="btn btn-primary editTerms" data-id="<?= 1; ?>" title="Edit T&C"><i class="bi bi-pen-fill"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</section>