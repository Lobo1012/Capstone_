<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3>Event Types</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="../admin.home.php"><p class="small">Home</p></a></li>
                        <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                        <li class="breadcrumb-item active"><p class="small">Event types</p></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline card-dark shadow">
                        <div class="card-header">
                            <h3 class="card-title"></h3>
                            <button type="button" class="btn btn-primary btn-sm" id="addEvent_typeBtn"><i class="bi bi-plus-lg"></i> Add Event Type</button>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example" class="table">
                                <thead>
                                    <tr>
                                        <th><h6>ID</h6></th>
                                        <th><h6>Event Types</h6></th>
                                        <th><h6>Actions</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach (displayEventTypeNames($pdo) as $eventType) : ?>
                                <tr>
                                    <td><p class="small"><?= $eventType['eventType_id'] ?></p></td>
                                    <td><p class="small"><?= $eventType['eventType_name'] ?></p></td>
                                    <td>
                                        <button class='btn btn-primary btn-sm editEvent_typebtn' data-id='<?= $eventType['eventType_id'] ?>' title="Edit"><i class="bi bi-pen-fill"></i></button>
                                        <button class='btn btn-danger btn-sm deleteEvent_typebtn' data-id='<?= $eventType['eventType_id'] ?>' title="Delete"><i class="bi bi-trash-fill"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>