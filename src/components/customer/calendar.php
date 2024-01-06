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
                                <h4 class="text-primary">Add Book</h4>
                            </div>
                            <a href="time.php" class="text-primary">Time</a>
                                <form action="../components/core/admin/approval/customer_approval/create_request.php" class="form-horizontal" id="request-form" method="POST" autocomplete="on">
                                    <!-- Hidden ID -->
                                    <input type="hidden" class="id" name="id">

                                    <!-- Event name input -->
                                    <div class="mb-2">
                                        <label class="h6" for="event">Event Name</label>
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
                                        <label class="h6" for="event_type">Event Type</label>
                                        <select name="event_type" class="form-select" style="width: 100%;" id="event_type" required>
                                            <option value="">None</option>
                                                <?= displayEventTypeOptions($pdo) ?>
                                        </select>
                                    </div>

                                    <!-- Venue rate/hour input -->
                                    <div class="mb-2">
                                        <label class="h6" for="request_venue">Select Venue</label>
                                        <select name="venue_name" class="form-select"style="width: 100%;" id="request_venue" required>
                                            <option value="">None</option>
                                            <?= displayVenueOptions($pdo) ?>
                                        </select>
                                    </div>

                                    <!-- Date started -->
                                    <div class="mb-2">
                                        <label class="h6" for="event-start">Event Started</label>
                                        <div class="input-group" id="event_started" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                            <input id="event_started" name="event_started" type="date" id="event-start" class="form-control" data-td-target="#event_started" required/>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <select name="event_start" class="form-select" style="width: 100%;" id="event-started" required>
                                            <option value="">00:00</option>
                                            <option value="">01:00</option>
                                            <option value="">02:00</option>
                                            <option value="">03:00</option>
                                            <option value="">04:00</option>
                                            <option value="">05:00</option>
                                            <option value="">06:00</option>
                                            <option value="">07:00</option>
                                            <option value="">08:00</option>
                                            <option value="">09:00</option>
                                            <option value="">10:00</option>
                                            <option value="">11:00</option>
                                            <option value="">12:00</option>
                                            <option value="">13:00</option>
                                            <option value="">14:00</option>
                                            <option value="">15:00</option>
                                            <option value="">16:00</option>
                                            <option value="">17:00</option>
                                            <option value="">18:00</option>
                                            <option value="">19:00</option>
                                            <option value="">20:00</option>
                                            <option value="">21:00</option>
                                            <option value="">22:00</option>
                                            <option value="">23:00</option>
                                        </select>
                                    </div>

                                    <!-- Event ended -->
                                    <div class="mb-2">
                                        <label class="h6" for="event-end">Event Ended</label>
                                        <div class="input-group" id="event_ended" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                            <input id="event_ended" name="event_ended" type="date" id="event-end" class="form-control" data-td-target="#event_ended" required/>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <select name="event_end" class="form-select" style="width: 100%;" id="event-ended" required>
                                            <option value="">00:00</option>
                                            <option value="">01:00</option>
                                            <option value="">02:00</option>
                                            <option value="">03:00</option>
                                            <option value="">04:00</option>
                                            <option value="">05:00</option>
                                            <option value="">06:00</option>
                                            <option value="">07:00</option>
                                            <option value="">08:00</option>
                                            <option value="">09:00</option>
                                            <option value="">10:00</option>
                                            <option value="">11:00</option>
                                            <option value="">12:00</option>
                                            <option value="">13:00</option>
                                            <option value="">14:00</option>
                                            <option value="">15:00</option>
                                            <option value="">16:00</option>
                                            <option value="">17:00</option>
                                            <option value="">18:00</option>
                                            <option value="">19:00</option>
                                            <option value="">20:00</option>
                                            <option value="">21:00</option>
                                            <option value="">22:00</option>
                                            <option value="">23:00</option>
                                        </select>
                                    </div>

                                    <!-- Venue rate/hour input -->
                                    <div class="mb-2">
                                        <label class="h6" for="venue_price">Venue Rate/hour.</label>
                                        <input type="text" name="venue_price" class="form-control" id="venue_price" readonly>
                                    </div>

                                    <!-- Payment option select -->
                                    <div class="form-group">
                                        <label class="h6" for="payment_option">Payment Options</label>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option1" value = 'Cash'>
                                            <label class="form-check-label" for="payment_option1">Cash (Walk-in Payment)</label>
                                        </div>
                                        <div class="mb-2 icheck-primary">
                                            <input class="form-check-input" type="radio" name="payment_option" id="payment_option2" value = 'GCash' checked>
                                            <label class="form-check-label" for="payment_option2">GCash (Online Payment)</label>
                                        </div>
                                    </div>
                                </form>

                            <!-- Update button -->
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-block btn-primary" form="request-form">Book</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>