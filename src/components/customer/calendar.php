<!-- Calendar Header -->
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
    
<!-- Calendar Content -->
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
                        <p><strong>Please Note:</strong></p>
                        <ul>
                            <li><strong>Payment Deadline:</strong> All bookings must be paid 30 minutes before the event starts. Failure to do so will automatically result in cancellation.</li>
                            <li><strong>Schedule Conflicts:</strong>
                            <ul>
                                <li>In case of conflicting bookings with other paid bookings for the same venue and schedule, your booking may be cancelled to prioritize confirmed reservations.</li>
                                <li>If departments have booked the same venue and schedule, your pending booking may be cancelled to fulfill their confirmed reservation.</li>
                            </ul>
                            </li>
                            <li><strong>Walk-In Payment Users:</strong> Please be advised that the school cashier's hours for walk-in payments are:</li>
                            <ul>
                                <li>Monday - Friday: 7:00 AM to 5:00 PM</li>
                            </ul>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Create Booking Form -->
            <div class="col">
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <form action="../components/core/admin/booking/customer_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                            <h4 class="text-primary">Book a Venue</h4>
                            <!-- Hidden ID -->
                            <input type="hidden" class="id" name="id">

                            <!-- Event Name -->
                            <div class="input-control mb-2">
                                <label class="h6" for="event">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="event">
                                <div class="error"></div>
                            </div>

                            <!-- Organization -->
                            <div class="mb-2">
                                <label class="h6" for="organization">Organization <span class='text-primary'>(Optional)</span></label>
                                <input type="text" name="organization" class="form-control" id="organization" placeholder='None'>
                            </div>

                            <!-- Description -->
                            <div class="text-control">
                                <label class="h6" for="description">Description</label>
                                <textarea type="text" name="description" class="form-control" id="description" maxlength="200"></textarea>
                                <h6 class="text-primary mt-1" id='remainingC'></h6>
                                <div class="error"></div>
                            </div>

                            <!-- Event Type -->
                            <div class="row">
                                <div class="col">
                                    <div class="select-control mb-2">
                                        <label class="h6" for="event_type">Event Type</label>
                                        <select name="event_type" class="form-control" style="width: 100%;" id="event_type">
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
                                        <select name="venue_name" class="form-control" style="width: 100%;" id="request_venue">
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
                                <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees">
                                <div class="error"></div>
                            </div>

                            <!-- Start Date -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-start">Start Date</label>
                                <input name="date_started" type="date" id="date-start" class="form-control" data-td-target="#event_started"/>
                                <div class="error"></div>
                            </div>

                            <!-- End Date -->
                            <div class="input-control mb-2">
                                <label class="h6" for="date-end">End Date</label>
                                <input  name="date_ended" type="date" id="date-end" class="form-control" data-td-target="#event_ended"/>
                                <div class="error"></div>
                            </div>

                            <!-- No. of Days -->
                            <div class="mb-2">
                                <label class="h6" for="total_days">No. of Days</label>
                                <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                            </div>

                            <div class="row">
                                <!-- Start Time -->
                                <div class="col">
                                    <div class="input-control mb-2">
                                        <label class="h6" for="start_time">Start Time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control"/>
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

                            <!-- Duration Hour -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration Hour</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Venue Rate/Hour -->
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Venue Rate/Hour</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" placeholder="0.00" readonly>
                            </div>

                            <!-- Total Price -->
                            <div class="mb-2">
                                <label class="h6" for="total_price">Total Price</label>
                                <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                            </div>

                            <!-- Payment Options -->
                            <div class="form-group">
                                <label class="h6" for="payment_option">Payment Options</label>

                                <!-- Cash -->
                                <div class="mb-2 icheck-primary">
                                    <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash' required>
                                    <label class="form-check-label" for="payment_option1">Cash (Walk-In Payment)</label>
                                </div>

                                <!-- PayPal -->
                                <div class="mb-2 icheck-primary">
                                    <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'Paypal' required>
                                    <label class="form-check-label" for="payment_option2">PayPal</label>
                                </div>

                                <!-- PayPal -->
                                <div class="mb-2 icheck-primary">
                                    <input class="form-check-input" type="radio" name="payment_option" id="payment_option3" value = 'Maya' required>
                                    <label class="form-check-label" for="payment_option3">Maya</label>
                                </div>

                                <hr/>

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
                                <div class="mb-2 mt-3 icheck-primary">
                                    <input type="checkbox" id="acceptTermsCheckbox" class="show toggle-password form-check-input" required>
                                    <label for="acceptTermsCheckbox" class="form-check-label">
                                        <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">terms of service.</a></h6>
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center mt-2">
                                <button type="submit" class="btn btn-block btn-primary" form="book-now">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>