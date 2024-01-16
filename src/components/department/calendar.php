<!-- Calendar header -->
<section class="content-header">
    <div class="container">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="m-0">Events</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="../department/home.php"><p class="small">Home</p></a></li>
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
                        <h4>Legend</h4>
                        <h5>
                            <span class="badge bg-primary ml-2">Customer</span>
                            <span class="badge bg-success ml-2">Department</span>
                            <span class="badge bg-danger ml-2">School events</span>
                        </h5>
                    </div>
                        <div id="calendar"></div>
                    </div>
                </div>
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <h2 class="text-danger text-center font-weight-bolder">Notice before booking an event venue!</h2>
                        <p style="line-height:2;">
                            The booking of the venues shall be made one week before the said scheduled date and subject to CHANGE/CANCELLATION in case there will be an urgent activity of the university. 
                            The requesting personel/officials are hereby responsible for the cleanliness and orderliness after the conduct of the said activity.
                        </p>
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
                            <div class="input-control mb-2">
                                <label class="h6" for="event">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="event" >
                                <div class="error"></div>
                            </div>

                            <!-- Organization -->
                            <div class="input-control mb-2">
                                <label class="h6" for="organization">Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization" >
                                <div class="error"></div>
                            </div>

                            <!-- Description -->
                            <div class="text-control">
                                <label class="h6" for="description">Description</label>
                                <textarea type="text" name="description" class="form-control" id="description" maxlength="200"></textarea>
                                <h6 class="text-primary mt-1" id='remainingC'></h6>
                                <div class="error"></div>
                            </div>

                            <div class="row">
                                <!-- Event type -->
                                <div class="col">
                                    <div class="select-control mb-2">
                                        <label class="h6" for="event_type">Event type</label>
                                        <select name="event_type" class="form-control" style="width: 100%;" id="event_type" >
                                            <option selected disabled value="">Event Type</option>
                                            <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                        <div class="error"></div>
                                    </div>
                                </div>

                                <!-- Venue select -->
                                <div class="col">
                                    <div class="select-control mb-2">
                                        <label class="h6" for="request_venue">Select venue</label>
                                        <select name="venue_name" class="form-control" style="width: 100%;" id="request_venue" >
                                            <option selected disabled value="">Choose Venue</option>
                                            <?= displayBookingVenue($pdo) ?>
                                        </select>
                                        <div class="error"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- No. of attendees -->
                            <div class="input-control mb-2">
                                <label class="h6" for="number_of_attendees">No. of attendees</label>
                                <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees" >
                                <div class="error"></div>
                            </div>

                            <!-- Date started -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-start">Start date</label>
                                    <input type="date" name="date_started" id="date-start" class="form-control" data-td-target="#event_started" />
                                    <div class="error"></div>
                                </div>

                            <!-- Event ended -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-end">End date</label>
                                    <input type="date" name="date_ended" id="date-end" class="form-control" data-td-target="#event_ended" />
                                    <div class="error"></div>
                                </div>
                                
                            <!-- No. of days display -->
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>

                            <div class="row">
                                <!-- Time started -->
                                <div class="col">
                                    <div class="input-control mb-2">
                                        <label class="h6" for="start_time">Start time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control" />
                                        <div class="error"></div>
                                    </div>
                                </div>

                                <!-- Time ended -->
                                <div class="col">
                                    <div class="input-control mb-2">
                                        <label class="h6" for="end_time">End time</label>
                                        <input type="time" name="end_time" id="end_time" class="form-control" oninput="validateBookingDuration()"/>
                                        <div class="error"></div>
                                    </div>
                                </div>      
                            </div>

                            <!-- Duration /hour input -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration hour.</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Time preparation option radio buttons -->
                            <div class="form-group mt-2">
                                <p class="text-info">Do you want to include 1 hour preparation time for your event?</p>
                                <div class="icheck-primary mb-1">
                                    <input class="form-check-input" type="radio" name="prep-time" id="prep-time" value="1" required>
                                    <label class="form-check-label" for="prep-time">Include 1 hour of preparation</label>
                                </div>
                                <div class="icheck-primary">
                                    <input class="form-check-input" type="radio" name="prep-time" id="no-prep-time" value="0" required>
                                    <label class="form-check-label" for="no-prep-time">No preparation time needed</label>
                                </div>
                            </div>

                            <hr/>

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