<!-- Calendar Header -->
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
    
<!-- Calendar Content -->
<section class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <!-- Booking Color Legends -->
                <div class="card shadow rounded-lg">
                    <div class="card-body"> 
                    <div class="text-center"> 
                        <h4>Legend</h4>
                        <h5>
                            <span class="badge bg-primary ml-2">Customer</span>
                            <span class="badge bg-success ml-2">Department</span>
                            <span class="badge bg-success ml-2">Office</span>
                            <span class="badge bg-danger ml-2">School Events</span>
                        </h5>
                    </div>
                        <div id="calendar"></div>
                    </div>
                </div>

                <!-- Booking NOTES -->
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <h2 class="text-danger text-center font-weight-bolder">Notice Before Booking an Event Venue!</h2>
                        <p style="line-height:2;">
                            The booking of the venues shall be made one week before the said scheduled date and subject to CHANGE/CANCELLATION in case there will be an urgent activity of the university. 
                            The requesting personel/officials are hereby responsible for the cleanliness and orderliness after the conduct of the said activity.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Create Booking Form -->
            <div class="col">
                <div class="card shadow rounded-lg">
                    <div class="card-body">                  
                        <form action="../components/core/admin/booking/department_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                            <h4 class="text-primary">Book a Venue</h4>

                            <!-- Event Name -->
                            <div class="input-control mb-2">
                                <label class="h6" for="event">Event Name</label>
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
                                <!-- Event Type -->
                                <div class="col">
                                    <div class="select-control mb-2">
                                        <label class="h6" for="event_type">Event Type</label>
                                        <select name="event_type" class="form-control" style="width: 100%;" id="event_type" >
                                            <option selected disabled value="">Event Type</option>
                                            <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                        <div class="error"></div>
                                    </div>
                                </div>

                                <!-- Venue -->
                                <div class="col">
                                    <div class="select-control mb-2">
                                        <label class="h6" for="request_venue">Select Venue</label>
                                        <select name="venue_name" class="form-control" style="width: 100%;" id="request_venue" >
                                            <option selected disabled value="">Choose Venue</option>
                                            <?= displayBookingVenue($pdo) ?>
                                        </select>
                                        <div class="error"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- No. of Attendees -->
                            <div class="input-control mb-2">
                                <label class="h6" for="number_of_attendees">No. of Attendees</label>
                                <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees" >
                                <div class="error"></div>
                            </div>

                            <!-- Start Date -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-start">Start Date</label>
                                <input type="date" name="date_started" id="date-start" class="form-control" data-td-target="#event_started" />
                                <div class="error"></div>
                            </div>

                            <!-- End Date -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-end">End Date</label>
                                <input type="date" name="date_ended" id="date-end" class="form-control" data-td-target="#event_ended" />
                                <div class="error"></div>
                            </div>
                                
                            <!-- No. of Days Display -->
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of Days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>

                            <div class="row">
                                <!-- Start Time -->
                                <div class="col">
                                    <div class="input-control mb-2">
                                        <label class="h6" for="start_time">Start Time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control" />
                                        <div class="error"></div>
                                    </div>
                                </div>

                                <!-- End Time -->
                                <div class="col">
                                    <div class="input-control mb-2">
                                        <label class="h6" for="end_time">End Time</label>
                                        <input type="time" name="end_time" id="end_time" class="form-control" oninput="validateBookingDuration()"/>
                                        <div class="error"></div>
                                    </div>
                                </div>      
                            </div>

                            <!-- Duration /Hour -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration Hour</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Time preparation -->
                            <div class="mb-2">
                                <label class="h6" for="prep_time">Preparation Time <span class="text-primary">(Optional)</span></label>
                                    <select name="prep-time" class="form-select" style="width: 100%;" id="prep-time">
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
                            <hr/>

                            <!-- Terms and Conditions -->
                            <div class="mb-2 icheck-primary">
                                <input type="checkbox" id="acceptTermsCheckbox" class="show toggle-password form-check-input" required>
                                <label for="acceptTermsCheckbox" class="form-check-label">
                                    <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">Terms of service.</a></h6>
                                </label>
                            </div>

                            <!-- Submit Button -->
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