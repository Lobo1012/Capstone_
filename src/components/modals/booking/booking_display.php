<!-- Bookings display -->
<div class="modal fade" id="displayBookingModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="displayBooking"><b>Booking Details</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <img src="../assets/icons/close.png" style="max-width:1rem;" alt="close">
                </button>
            </div>

            <!-- Booking details -->
            <div class="modal-body">
                <div class="container-fluid">
                    <dl>
                        <dt class="text-muted">Event Name</dt>
                        <dd id="display_event_name" class="fw-bold fs-4"></dd>
                        <hr>
                        <dt class="text-muted">Event Type</dt>
                        <dd id="display_event_type"></dd>
                        <hr>
                        <dt class="text-muted">Organization</dt>
                        <dd id="display_organization"></dd>
                        <hr>
                        <dt class="text-muted">Description</dt>
                        <dd id="display_discription"></dd>
                        <hr>
                        <dt class="text-muted">Venue Name</dt>
                        <dd id="display_venue_name"></dd>
                        <hr>
                        <dt class="text-muted">Event Started</dt>
                        <dd id="display_event_started"></dd>
                        <hr>
                        <dt class="text-muted">Event Ended</dt>
                        <dd id="display_event_ended"></dd>
                        <hr>
                        <dt class="text-muted">Booked By</dt>
                        <dd id="display_booked_by"></dd>
                        <hr>
                        <dt class="text-muted">Role</dt>
                        <dd id="display_role"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>