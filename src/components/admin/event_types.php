<section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Event Types</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><i class="bi bi-chevron-right"></i></li>
                        <li class="breadcrumb-item active">Event types</li>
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
                                        <th>ID</th>
                                        <th>Event Types</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
<<<<<<< HEAD
                                <?php foreach (displayEventTypeNames($pdo) as $eventType) : ?>
                                <tr>
                                    <td><?= $eventType['event_type_id'] ?></td>
                                    <td><?= $eventType['event_type_name'] ?></td>
                                    <td>
                                        <button class='btn btn-primary btn-sm editEvent_typebtn' data-id='<?= $eventType['event_type_id'] ?>'><i class="bi bi-pen-fill"></i> Edit</button>
                                        <button class='btn btn-danger btn-sm deleteEvent_typebtn' data-id='<?= $eventType['event_type_id'] ?>'><i class="bi bi-trash-fill"></i> Delete</button>
                                    </td>
                                </tr>
                                <?php endforeach ?>
=======
                                    <?php foreach (displayEventTypeNames($pdo) as $event_type): ?>
                                        <tr>
                                            <td><?= $event_type['event-type_id'] ?></td>
                                            <td><?= $event_type['event_type_name'] ?></td>
                                            <td>
                                                <button class='btn btn-primary btn-sm editEvent_typebtn' data-id='<?= $event_type['event_type_id'] ?>'><i class="bi bi-pen-fill"></i>Edit</button>
                                                <button class='btn btn-danger btn-sm deleteEvent_typebtn' data-id='<?= $event_type['event_type_id'] ?>'><i class="bi bi-trash-fill"></i>Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
>>>>>>> 6456be3843f9c08a9608c35e2c32a3d50cf8ce6e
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