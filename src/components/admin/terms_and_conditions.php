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
    <form action="../components/core/admin/terms_and_conditions/terms_edit.php" class="form-horizontal h6" method="post">
        <div class="container-fluid">
            <div class="row gutters">
                <div class="col-xl-9">
                    <div class="card shadow h-100 rounded-lg">
                        <div class="card-body">
                            <div class="form-group row">
                                <h4 class="text-primary">Customize terms and conditions</h4>
                            </div>
                            <hr>
                            <!-- Term #1 -->
                            <div class="form-group row">
                                <label for="term-1" class="col-sm-2 col-form-label">Term #1</label>
                                <div class="col-sm-10">
                                    <textarea id="term-1" name="term-1" class="form-control" rows="6"><?= htmlspecialchars($terms['term_1']) ?></textarea>
                                </div>
                            </div>

                            <!-- Term #2 -->
                            <div class="form-group row">
                                <label for="term-2" class="col-sm-2 col-form-label">Term #2</label>
                                <div class="col-sm-10">
                                    <textarea id="term-2" name="term-2" class="form-control" rows="6"><?= htmlspecialchars($terms['term_2']) ?></textarea>
                                </div>
                            </div>

                            <!-- Term #3 -->
                            <div class="form-group row">
                                <label for="term-3" class="col-sm-2 col-form-label">Term #3</label>
                                <div class="col-sm-10">
                                    <textarea id="term-3" name="term-3" class="form-control" rows="6"><?= htmlspecialchars($terms['term_3']) ?></textarea>
                                </div>
                            </div>

                            <!-- Term #4 -->
                            <div class="form-group row">
                                <label for="term-4" class="col-sm-2 col-form-label">Term #4</label>
                                <div class="col-sm-10">
                                    <textarea id="term-4" name="term-4" class="form-control" rows="6"><?= htmlspecialchars($terms['term_4']) ?></textarea>
                                </div>
                            </div>

                            <!-- Term #5 -->
                            <div class="form-group row">
                                <label for="term-5" class="col-sm-2 col-form-label">Term #5</label>
                                <div class="col-sm-10">
                                    <textarea id="term-5" name="term-5" class="form-control" rows="6"><?= htmlspecialchars($terms['term_5']) ?></textarea>
                                </div>
                            </div>

                            <!-- Term #6 -->
                            <div class="form-group row">
                                <label for="term-6" class="col-sm-2 col-form-label">Term #6</label>
                                <div class="col-sm-10">
                                    <textarea id="term-6" name="term-6" class="form-control" rows="6"><?= htmlspecialchars($terms['term_6']) ?></textarea>
                                </div>
                            </div>

                            <!-- Update button -->
                            <div class="text-center mt-2 mb-2">
                                <button type="submit" class="btn btn-block btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>