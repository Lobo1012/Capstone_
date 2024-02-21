<!-- Calendar header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Events</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../admin/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Calendar</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Calendar content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-8">
                <div class="card shadow rounded-lg">
                    <div class="card-body"> 
                        <div class="text-center"> 
                            <h4>Legend</h4>
                            <h5>
                                <span class="badge bg-primary ml-2">Customer</span>
                                <span class="badge bg-success ml-2">Department</span>
                                <span class="badge bg-warning ml-2">Office</span>
                                <span class="badge bg-danger ml-2">School Events</span>
                            </h5>
                        </div>
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
            
            <div class="col">
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <form action="../components/core/admin/booking/school_events/create_school_event.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                            <h4 class="text-primary">Add School Event</h4>    
                            <!-- Event name -->
                            <div class="mb-2">
                                <label class="h6" for="event">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="event" required>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label class="h6" for="description">Description</label>
                                <textarea type="text" name="description" class="form-control" id="description" required></textarea>
                            </div>

                            <div class="row">
                                <!-- Event type -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="event_type">Event Type</label>
                                        <select name="event_type" class="form-control" style="width: 100%;" id="event_type" required>
                                            <option selected disabled value="">Event Type</option>
                                            <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Venue -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="request_venue">Select Venue</label>
                                        <select name="venue_name" class="form-control" style="width: 100%;" id="request_venue" required>
                                            <option selected disabled value="">Choose venue</option>
                                            <?= displayVenueOptions($pdo) ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Date started -->
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start Date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_started" id="date-start" class="form-control" data-td-target="#event_started" required/>
                                </div>
                            </div>

                            <!-- Date ended -->
                            <div class="mb-2">
                                <label class="h6" for="date-end">End Date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_ended" id="date-end" class="form-control" data-td-target="#event_ended" required/>
                                </div>
                            </div>

                            <!-- No. of days display -->
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of Days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>

                            <div class="row">
                                <!-- Time started -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="start_time">Start Time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control" required/>
                                    </div>
                                </div>

                                <!-- Time ended -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="end_time">End Time</label>
                                        <input type="time" name="end_time" id="end_time" class="form-control" oninput="validateBookingDuration()" required/>
                                    </div>
                                </div>      
                            </div>

                            <!-- Duration/hour display -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration Hour</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Preparation time -->
                            <div class="mb-2">
                                <label class="h6" for="prep_time">Preparation Time <span class="text-primary">(Optional)</span></label>
                                <select name="prep_time" class="form-select" style="width: 100%;" id="prep_time">
                                    <option value="0">None</option>
                                    <option value="1">1 Hour</option>
                                    <option value="2">2 Hours</option>
                                    <option value="3">3 Hours</option>
                                    <option value="4">4 Hours</option>
                                    <option value="5">5 Hours</option>
                                    <option value="6">6 Hours</option>
                                    <option value="7">7 Hours</option>
                                    <option value="8">8 Hours</option>
                                    <option value="9">9 Hours</option>
                                    <option value="10">10 Hours</option>
                                    <option value="11">11 Hours</option>
                                    <option value="12">12 Hours</option>
                                    <option value="13">13 Hours</option>
                                    <option value="14">14 Hours</option>
                                    <option value="15">15 Hours</option>
                                    <option value="16">16 Hours</option>
                                    <option value="17">17 Hours</option>
                                    <option value="18">18 Hours</option>
                                    <option value="19">19 Hours</option>
                                    <option value="20">20 Hours</option>
                                    <option value="21">21 Hours</option>
                                    <option value="22">22 Hours</option>
                                    <option value="23">23 Hours</option>
                                    <option value="24">24 Hours</option>
                                </select>
                            </div>

                            <!-- Submit button -->
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-block btn-primary" form="book-now">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>