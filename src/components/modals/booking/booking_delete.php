<!-- Delete Booking -->
<div class="modal fade" id="deleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deleteBooking"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteBooking"><b>Confirm Delete Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/booking_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="booking-id" class="id">

                    <input type="hidden" name="event-name" value="<?= htmlspecialchars($booking['event_name']) ?>">

                    <input type="hidden" name="event-type" value="<?= htmlspecialchars($booking['event_type']) ?>">

                    <input type="hidden" name="organization" value="<?= htmlspecialchars($booking['organization']) ?>">

                    <input type="hidden" name="description" value="<?= htmlspecialchars($booking['description']) ?>">

                    <input type="hidden" name="venue-name" value="<?= htmlspecialchars($booking['venue_name']) ?>">

                    <input type="hidden" name="event-started" value="<?= htmlspecialchars($booking['event_started']) ?>">

                    <input type="hidden" name="event-ended" value="<?= htmlspecialchars($booking['event_ended']) ?>">

                    <input type="hidden" name="bookedBy" value="<?= htmlspecialchars($booking['bookedBy']) ?>">
                    
                    <input type="hidden" name="role" value="<?= htmlspecialchars($booking['role']) ?>">
                </form>
                    
                <h5 class="bold description">Are you sure you want to Delete this booking?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Delete Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete</button>
            </div>
        </div>
    </div>
</div>