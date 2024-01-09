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
                            <form action="../components/core/admin/booking/customer_booking/create_booking.php" class="form-horizontal" id="book-now" method="POST" autocomplete="on">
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

                                <!-- select venue -->
                                <div class="mb-2">
                                    <label class="h6" for="event_type">Event type</label>
                                    <select name="event_type" class="form-select" style="width: 100%;" id="event_type" required>
                                        <option selected disabled value="">Event type</option>
                                        <?= displayEventTypeOptions($pdo) ?>
                                    </select>
                                </div>

                                <!-- Venue rate/hour input -->
                                <div class="mb-2">
                                    <label class="h6" for="request_venue">Select venue</label>
                                    <select name="venue_name" class="form-select"style="width: 100%;" id="request_venue" required>
                                        <option selected disabled value="">Choose Venue</option>
                                        <?= displayVenueOptions($pdo) ?>
                                    </select>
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

                                <!-- No of days -->
                                <div class="mb-2">
                                    <label class="h6" for="total_days">No. of days</label>
                                    <input type="text" name="total_days" class="form-control" id="total_days" readonly>
                                </div>

                                <div class="row">
                                    <!-- Start time -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6" for="start_time">Start time</label>
                                            <input type="time" name="start_time" id="start_time" class="form-control" step="3600"/>
                                        </div>
                                    </div>

                                    <!-- End time -->
                                    <div class="col">
                                        <div class="mb-2">
                                            <label class="h6" for="end_time">End time</label>
                                            <input type="time" name="end_time" id="end_time" class="form-control" step="3600"/>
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
                                        <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash'>
                                        <label class="form-check-label" for="payment_option1">Cash (Walk-in payment)</label>
                                    </div>

                                    <!-- Paypal -->
                                    <div class="mb-2 icheck-primary">
                                        <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'Paypal'>
                                        <label class="form-check-label" for="payment_option2">Paypal</label>
                                    </div>
                                    <div class="mb-2 icheck-primary">
                                        <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'Maya'>
                                        <label class="form-check-label" for="payment_option3">Maya</label>
                                    </div>
                                </div>

                                <!-- <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" required>
                                    <label class="custom-control-label">
                                        <h6 class="mt-1">By clicking "Submit", you accept our <a class="text-primary" style="cursor:pointer;">Terms of service.</a></h6>
                                    </label>
                                </div> -->
                            </form>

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
    function validateTime() {
      var startTime = document.getElementById('start_time').value;
      var endTime = document.getElementById('end_time').value;

      // Use regex to check if the selected time is in the format HH:mm
      var timeRegex = /^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/;

      if (timeRegex.test(startTime) && timeRegex.test(endTime)) {
        document.getElementById('timeForm').classList.add('was-validated');
        document.getElementById('validationServer03Feedback').style.display = 'none';
      } else {
        document.getElementById('timeForm').classList.remove('was-validated');
        document.getElementById('validationServer03Feedback').style.display = 'block';
      }
    }
</script>