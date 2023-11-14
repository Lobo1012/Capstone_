<!-- Manage Venue Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Manage Venue</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Manage Venue</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Manage Venue content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-dark shadow">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <button type="button" class="btn btn-primary btn-sm" id="addVenueBtn"><i class="bi bi-plus-lg"></i> Add Venue</button>
                    </div>
                    <div class="card-body">
                        <table id="example" class="table">
                            <thead>
                                <tr>
                                    <th><h6>Id</h6></th>
                                    <th><h6>Venue Name</h6></th>
                                    <th><h6>Price Per Hour</h6></th>
                                    <th><h6>Photo</h6></th>
                                    <th><h6>Actions</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?= displayVenuesTable($pdo) ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .venue-img {
        border-radius: 0.1rem;
        transition: transform 0.4s ease-in-out;
    }
    .venue-img:hover {
        transform: scale(10.0);
    }
</style>