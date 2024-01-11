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
        <div class="row">
            <div class="col-xl-8">
                <div class="card shadow rounded-lg">
                    <div class="card-body"> 
                    <div class="text-center"> 
                        <h5>Legend</h5>
                        <h6><span class="badge bg-primary ml-2">Customer</span><span class="badge bg-success ml-2">Department</span><span class="badge bg-danger ml-2">School events</span></h6>
                    </div>
                        <div id="calendar"></div>
                    </div>
                </div>
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <h2 class="text-danger text-center font-weight-bolder">Notice before booking an event venue!</h2>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                        <p></p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow rounded-lg">
                    <div class="card-body">                  
                        <!-- <a href="time.php" class="text-primary">Recurrence</a> -->
                        <form action="../components/core/admin/booking/department_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                            <h4 class="text-primary">Book a venue</h4>    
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

                            <!-- Preparation time -->
                            <div class="mb-2">
                                <label class="h6" for="prepration_time">Preparation time <span class="text-primary">(Optional)</span></label>
                                <select name="prepration_time" class="form-select" style="width: 100%;" id="prepration_time">
                                    <option value="">Select hour</option>
                                    <option value="1">1 hour</option>
                                    <option value="2">2 hours</option>
                                    <option value="3">3 hours</option>
                                    <option value="4">4 hours</option>
                                    <option value="5">5 hours</option>
                                    <option value="6">6 hours</option>
                                    <option value="7">7 hours</option>
                                    <option value="8">8 hours</option>
                                    <option value="9">9 hours</option>
                                    <option value="10">10 hours</option>
                                    <option value="11">11 hours</option>
                                    <option value="12">12 hours</option>
                                </select>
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
                                        <input type="time" name="start_time" id="start_time" class="form-control" required/>
                                    </div>
                                </div>

                                <!-- Time ended -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="end_time">End time</label>
                                        <input type="time" name="end_time" id="end_time" class="form-control" oninput="validateBookingDuration()" required/>
                                    </div>
                                </div>      
                            </div>

                            <!-- Duration /hour input display -->
                            <div class="mb-3">
                                <label class="h6" for="duration_hour">Duration hour.</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Terms and condition -->
                            <div class="mb-2 icheck-primary">
                                <input type="checkbox" id="acceptTermsCheckbox" class="show toggle-password form-check-input" required>
                                <label for="acceptTermsCheckbox" class="form-check-label">
                                    <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">Terms of service.</a></h6>
                                </label>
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