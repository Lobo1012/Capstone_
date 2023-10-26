<!-- Approver account delete -->
<div class="modal fade" id="deleteBookingModal" tabindex="-1" role="dialog" aria-labelledby="deleteBooking"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteBooking"><b>Confirm Booking Deletion</b></h4>
<<<<<<< Updated upstream
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <img src="../assets/icons/close.png" style="max-width:1rem;" alt="close">
                </button>
=======
>>>>>>> Stashed changes
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/booking_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="booking-id" class="id" value="<?= $booking['booking_id'] ?>">
                    <input type="hidden" name="event-name" value="<?= $booking['event_name'] ?>">
                    <input type="hidden" name="event-type" value="<?= $booking['event_type'] ?>">
                    <input type="hidden" name="organization" value="<?= $booking['organization'] ?>">
                    <input type="hidden" name="description" value="<?= $booking['description'] ?>">
                    <input type="hidden" name="venue-name" value="<?= $booking['venue_name'] ?>">
                    <input type="hidden" name="event-started" value="<?= $booking['event_started'] ?>">
                    <input type="hidden" name="event-ended" value="<?= $booking['event_ended'] ?>">
                    <input type="hidden" name="bookedBy" value="<?= $booking['bookedBy'] ?>">
                    <input type="hidden" name="role" value="<?= $booking['role'] ?>">
                </form>
                    
                <h5 class="bold description">Are you sure you want to delete this booking?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete</button>
            </div>
        </div>
    </div>
</div>