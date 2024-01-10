<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Events</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../customer/home.php"><p class="small">Home</p></a></li>
                    <li class="breadcrumb-item"><p class="small"><i class="bi bi-chevron-right"></i></p></li>
                    <li class="breadcrumb-item active"><p class="small">Calendar</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>
    
<!-- Calendar content -->
<section class="content">
    <div class="container">
        <div class="row gutters">
            <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                <div class="card shadow rounded-lg">
                    <div class="card-body"> 
                    <div class="text-center"> 
                        <h5>Legend</h5>
                        <h6><span class="badge bg-primary ml-2">Customer</span><span class="badge bg-success ml-2">Department</span><span class="badge bg-danger ml-2">School events</span><span class="badge bg-warning ml-2">Test only</span></h6>
                    </div>
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <div class="form-group row">
                            <h4 class="text-primary">Book a venue</h4>
                        </div>
                    
                        <!-- <a href="time.php" class="text-primary">Recurrence</a> -->
                        <form action="../components/core/admin/booking/department_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="off">
                            <!-- Event name -->
                            <div class="mb-2">
                                <label class="h6" for="event">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="event" required>
                            </div>

                            <!-- Organization -->
                            <div class="mb-2">
                                <label class="h6" for="organization">Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization" required>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label class="h6" for="description">Description</label>
                                <textarea type="text" name="description" class="form-control" id="description" required></textarea>
                            </div>

                            <!-- Event type -->
                            <div class="mb-2">
                                <label class="h6" for="event_type">Event type</label>
                                <select name="event_type" class="form-select" style="width: 100%;" id="event_type" required>
                                    <option value="Others">Event Type</option>
                                    <?= displayEventTypeOptions($pdo) ?>
                                </select>
                            </div>

                            <!-- Venue rate/hour -->
                            <div class="mb-2">
                                <label class="h6" for="request_venue">Select venue</label>
                                <select name="venue_name" class="form-select"style="width: 100%;" id="request_venue" required>
                                    <option value="">Choose Venue</option>
                                    <?= displayVenueOptions($pdo) ?>
                                </select>
                            </div>

                            <!-- No. of attendees -->
                            <div class="mb-2">
                                <label class="h6" for="number_of_attendees">No. of attendees</label>
                                <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees" required>
                            </div>

                            <!-- Date started -->
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_started" id="date-start" class="form-control" data-td-target="#event_started" required/>
                                </div>
                            </div>

                            <!-- Event ended -->
                            <div class="mb-2">
                                <label class="h6" for="date-end">End date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="date" name="date_ended" id="date-end" class="form-control" data-td-target="#event_ended" required/>
                                </div>
                            </div>

                            <!-- No. of days display -->
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>

                            <div class="row">
                                <!-- Time started -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="start_time">Start time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control"/>
                                    </div>
                                </div>

                                <!-- Time ended -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="end_time">End time</label>
                                        <input type="time" name="end_time" id="end_time" class="form-control" oninput="validateBookingDuration()"/>
                                    </div>
                                </div>      
                            </div>

                            <!-- Duration /hour input display -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration hour.</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Terms and condition -->
                            <!-- <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" required>
                                <label class="custom-control-label">
                                    <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary" style="cursor:pointer;">Terms of service.</a></h6>
                                </label>
                            </div> -->

                            <!-- Terms and condition -->
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" id="acceptTermsCheckbox" class="show toggle-password custom-control-input" required>
                                <label for="acceptTermsCheckbox" class="custom-control-label">
                                    <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">Terms of service.</a></h6>
                                </label>
                            </div>
                        </form>

                        <!-- Submit button -->
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-block btn-primary" form="book-now">Schedule</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Function to validate booking duration
    function validateBookingDuration() {
        // Get start and end time values
        var startTime = document.getElementById('start_time').valueAsDate;
        var endTime = document.getElementById('end_time').valueAsDate;

        // Calculate time difference in milliseconds
        var timeDiff = endTime - startTime;

        // Convert time difference to hours
        var hoursDiff = timeDiff / (1000 * 3600);

        // Check if the duration is less than 1 hour
        if (hoursDiff < 1) {
            // Set custom validity message
            document.getElementById('end_time').setCustomValidity('Minimum booking duration is 1 hour.');
        } else {
            // Clear custom validity message
            document.getElementById('end_time').setCustomValidity('');
        }
    }
</script>