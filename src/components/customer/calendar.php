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
                        <p><strong>Please note:</strong></p>
                        <ul>
                            <li><strong>Payment Deadline:</strong> All bookings must be paid 30 minutes before the event starts. Failure to do so will automatically result in cancellation.</li>
                            <li><strong>Schedule Conflicts:</strong>
                            <ul>
                                <li>In case of conflicting bookings with other paid bookings for the same venue and schedule, your booking may be cancelled to prioritize confirmed reservations.</li>
                                <li>If departments have booked the same venue and schedule with confirmed payments, your pending booking may be cancelled to fulfill their confirmed reservation.</li>
                            </ul>
                            </li>
                            <li><strong>Walk-in Payment Users:</strong>Please be advised that the school cashier's hours for walk-in payments are:</li>
                            <ul>
                                <li>Monday - Friday: 7:00 AM to 5:00 PM</li>
                            </ul>
                        </ul>
                        <p><strong>Tips for a Smooth Booking Experience:</strong></p>
                        <ul>
                            <li>We recommend completing your payment within 24 hours of booking to secure your preferred time slot.</li>
                            <li>If you anticipate delays in payment, consider choosing a less in-demand time slot or exploring alternate venues.</li>
                            <li>Feel free to contact us if you have any questions or require assistance with the booking process.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow rounded-lg">
                    <div class="card-body">
                        <!-- <a href="time.php" class="text-primary">Recurrence</a> -->
                        <form action="../components/core/admin/booking/customer_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
                            
                            <h4 class="text-primary">Book a venue</h4>
                            <!-- Hidden ID -->
                            <input type="hidden" class="id" name="id">

                            <!-- Event name input -->
                            <div class="mb-2">
                                <label class="h6" for="event">Event name</label>
                                <input type="text" name="event_name" class="form-control" id="event" required>
                            </div>

                                <!-- Organization input -->
                            <div class="mb-2">
                                <label class="h6" for="organization">Organization</label>
                                <input type="text" name="organization" class="form-control" id="organization" required>
                            </div>

                            <!-- Description textarea -->
                            <div class="form-group">
                                <label class="h6" for="description">Description</label>
                                <textarea type="text" name="description" class="form-control" id="description" required></textarea>
                            </div>

                            <!-- Event type select -->
                            <div class="row">
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="event_type">Event type</label>
                                        <select name="event_type" class="form-control" style="width: 100%;" id="event_type" required>
                                            <option selected disabled value="">Event type</option>
                                            <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Venue select -->
                                <div class="col">
                                    <div class="mb-2">
                                        <label class="h6" for="request_venue">Select venue</label>
                                        <select name="venue_name" class="form-control" style="width: 100%;" id="request_venue" required>
                                            <option selected disabled value="">Choose Venue</option>
                                            <?= displayBookingVenue($pdo) ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- No of attendees -->
                            <div class="mb-2">
                                <label class="h6" for="number_of_attendees">No. of attendees</label>
                                <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees" min="<?//php echo $venue_capacity; ?>" max="<?//php echo $venue_capacity; ?>" required>
                            </div>

                            <!-- Date started -->
                            <div class="mb-2">
                                <label class="h6" for="date-start">Start date</label>
                                <div class="input-group" id="date_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input name="date_started" type="date" id="date-start" class="form-control" data-td-target="#event_started" required/>
                                </div>
                            </div>

                            <!-- Event ended -->
                            <div class="mb-2">
                                <label class="h6" for="date-end">End date</label>
                                <div class="input-group" id="date_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input  name="date_ended" type="date" id="date-end" class="form-control" data-td-target="#event_ended" required/>
                                </div>
                            </div>

                            <!-- No of days input -->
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

                            <!-- Duration /hour input -->
                            <div class="mb-2">
                                <label class="h6" for="duration_hour">Duration hour.</label>
                                <input type="text" name="duration_hour" class="form-control" id="totalDuration" readonly>
                            </div>

                            <!-- Venue rate/hour input -->
                            <div class="mb-2">
                                <label class="h6" for="venue_price">Venue rate/hour.</label>
                                <input type="text" name="venue_price" class="form-control" id="venue_price" placeholder="0.00" readonly>
                            </div>

                            <!-- Total Price input -->
                            <div class="mb-2">
                                <label class="h6" for="total_price">Total price.</label>
                                <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                            </div>

                            <!-- Payment option select -->
                            <div class="form-group">
                                <label class="h6" for="payment_option">Payment options</label>

                                <!-- Cash -->
                                <div class="mb-2 icheck-primary">
                                    <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash' required>
                                    <label class="form-check-label" for="payment_option1">Cash (Walk-in payment)</label>
                                </div>

                                <!-- Paypal -->
                                <div class="mb-2 icheck-primary">
                                    <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'Paypal' required>
                                    <label class="form-check-label" for="payment_option2">Paypal</label>
                                </div>

                                <hr/>

                                <!-- Time preparation option radio buttons -->
                                <div class="form-group mt-2">
                                    <p class="text-info">Add 1 hour of free preparation time to your booking.</p>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="prep-time" id="prep-time" value="prep-time" required>
                                        <label class="form-check-label" for="prep-time">Include 1 hour of preparation</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="prep-time" id="no-prep-time" value="no-prep-time" required>
                                        <label class="form-check-label" for="no-prep-time">No preparation time needed</label>
                                    </div>
                                </div>

                                <hr/>

                                <!-- Terms and condition -->
                                <div class="mb-2 mt-3 icheck-primary">
                                    <input type="checkbox" id="acceptTermsCheckbox" class="show toggle-password form-check-input" required>
                                    <label for="acceptTermsCheckbox" class="form-check-label">
                                        <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary termsAndCondition" style="cursor:pointer;">terms of service.</a></h6>
                                    </label>
                                </div>
                            </div>

                            <!-- Update button -->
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

<script>
    // JavaScript to update the venue rate input when a venue is selected
    document.addEventListener('DOMContentLoaded', function () {
        var selectedOption = document.getElementById('request_venue').options[document.getElementById('request_venue').selectedIndex];
        var venuePrice = selectedOption.getAttribute('data-price');
        document.getElementById('venue_price').value = venuePrice;
    });

    // Add event listener for changes in the venue select
    document.getElementById('request_venue').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var venuePrice = selectedOption.getAttribute('data-price');
        document.getElementById('venue_price').value = venuePrice;
    });
</script>