<!-- Customer profile header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Customize Page</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <p class="small"><a href="home.php"> Home</p></a>
                    </li>

                    <li class="breadcrumb-item">
                        <p class="small"><i class="bi bi-chevron-right"></i></p>
                    </li>

                    <li class="breadcrumb-item active">
                        <p class="small"> Customize Page</p>
                    </li>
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
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <div class="account-settings">
                            <div class="user-profile">
                                <div class="user-avatar">
                                    <img src="../assets/image/4.png" class="img-fluid img-thumbnail img-circle"
                                        alt="Maxwell Admin">
                                </div>

                                <label for="fileUpload" class="file-upload btn btn-primary btn-sm shadow">
                                    <i class="bi bi-cloud-arrow-up-fill"></i> Upload photo
                                    <input id="fileUpload" type="file">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-9">
                <div class="card shadow h-100 rounded-lg">
                    <div class="card-body">
                        <div class="form-group now">
                            <h4 class="text-primary"> Customize Page</h4>
                        </div>
                        <hr>

                        <form class="form-horizontal h6">
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 col-form-label" placeholder="Brandname">Brand Name</label>
                                <div class="col-sm-10">
                                    <input type="email" class="form-control" id="inputName">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputEmail" class="col-sm-2 col-form-label" placeholder="Hero">Hero: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" id="mainpage"></input>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="about" class="col-sm-2 col-form-label" placeholder="About">About: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" id="about"></input>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-2 col-form-label" placeholder="None">Section: </label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" id="none"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="offset-sm-2 col-sm-12">
                                    <button type="submit" class="btn btn-danger"> Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</section>