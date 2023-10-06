<!-- Form for create schedule -->
<div class="col-md-3">
    <div class="cardt rounded-0 shadow">
        <div class="card-header bg-gradient bg-primary text-light">
            <h5 class="card-title">Schedule Form</h5>
        </div>
        <div class="card-body">
            <div class="container-fluid">
                <form action="../components/core/admin/sched/schedule_process.php" method="post" id="schedule-form">
                    <input type="hidden" name="id" value="">

                    <div class="form-group mb-2">
                        <label for="event-name" class="control-label">Event name</label>
                        <input type="text" class="form-control form-control-sm rounded-0" name="event_name" id="event-name" required>
                    </div>

                    <div class="form-group mb-2">
                        <label for="description" class="control-label">Description</label>
                        <textarea rows="3" class="form-control form-control-sm rounded-0" name="description" id="description" required></textarea>
                    </div>

                    <div class="form-group mb-2">
                        <label for="venue" class="control-label">Venue</label>
                        <select name="venue" id="venue" required>
                            <option value="">- Select a venue -</option>
                            <?php foreach ($venue->fetchVenueNames() as $venue) : ?>
                                <option value="<?= $venue['venue_name']; ?>"><?= ucfirst($venue['venue_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-2">
                        <label for="start_datetime" class="control-label">Start</label>
                        <input type="datetime-local" class="form-control form-control-sm rounded-0" name="start_datetime" id="start_datetime" required>
                    </div>

                    <div class="form-group mb-2">
                        <label for="end_datetime" class="control-label">End</label>
                        <input type="datetime-local" class="form-control form-control-sm rounded-0" name="end_datetime" id="end_datetime" required>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-footer">
            <div class="text-center">
                <button class="btn btn-primary btn-sm rounded-0" type="submit" form="schedule-form"><i class="fa fa-save"></i> Save</button>
                <button class="btn btn-default border btn-sm rounded-0" type="reset" form="schedule-form"><i class="fa fa-reset"></i> Cancel</button>
            </div>
        </div>
    </div>
</div>
</div>
</div>