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
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
                <div class="col-xl-3">
                    <div class="card shadow rounded-lg">
                        <div class="card-body">
                            <div class="form-group row">
                                <h4 class="text-primary">Add booking</h4>
                            </div>
                            
                            <a href="home.php" class="text-primary">Date</a>
                                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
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

                                    <!-- No of attendees -->
                                    <div class="mb-2">
                                        <label class="h6" for="number_of_attendees">Number of attendees</label>
                                        <input type="number" name="number_of_attendees" class="form-control" id="number_of_attendees" min="<?//php echo $venue_capacity; ?>" max="<?//php echo $venue_capacity; ?>" required>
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
                                            <option value="">Select event type</option>
                                                <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                    </div>

                                    <!-- Venue rate/hour input -->
                                    <div class="mb-2">
                                        <label class="h6" for="request_venue">Select venue</label>
                                        <select name="venue_name" class="form-select"style="width: 100%;" id="request_venue" required>
                                            <option value="">Select Venue</option>
                                            <?= displayVenueOptions($pdo) ?>
                                        </select>
                                    </div>

                                    <!-- Date started -->
                                    <div class="mb-2">
                                        <label class="h6" for="event-start">Select date</label>
                                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                            <input id="event_started" name="event_started" type="date" id="event-start" class="form-control" data-td-target="#event_started" required/>
                                        </div>
                                    </div>

                                    <!-- Start time -->
                                    <div class="mb-2">
                                        <label class="h6" for="start_time">Start time</label>
                                        <input type="time" name="start_time" id="start_time" class="form-control" value="" />
                                    </div>

                                    <!-- Duration hour -->
                                    <div class="mb-2">
                                        <label class="h6" for="request_venue">Duration hour</label>
                                        <select name="duration_hour" class="form-select" style="width: 100%;" id="duration_hour" required>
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

                                    <!-- Venue rate/hour input -->
                                    <div class="mb-2">
                                        <label class="h6" for="venue_price">Venue rate/hour.</label>
                                        <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                                    </div>

                                    <!-- Total Price input -->
                                    <div class="mb-2">
                                        <label class="h6" for="total_price">Total price.</label>
                                        <input type="text" name="total_price" class="form-control" id="total_price" readonly>
                                    </div>

                                    <!-- Payment option select -->
                                    <div class="form-group">
                                        <label class="h6" for="payment_option">Payment options</label>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash'>
                                            <label class="form-check-label" for="payment_option1">Cash (walk-in payment)</label>
                                        </div>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'GCash' checked>
                                            <label class="form-check-label" for="payment_option2">GCash (online payment)</label>
                                        </div>
                                    </div>
                                </form>

                            <!-- Update button -->
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-block btn-primary" form="request-form">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>