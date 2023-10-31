<!-- Confirm department request -->
<div class="modal fade" id="customerBookPaymentModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b>Booking Confirmation</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/booking_confirm.php" id="confirm-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="booking_id" class="id">
                    <input type="hidden" name="venue_name"  id="venueName" >
                    <input type="hidden" name="equipments"  id="equipments" >
                    <input type="hidden" name="event_name"  id="eventName" >
                    <input type="hidden" name="eventType"  id="event_type" >
                    <input type="hidden" name="organization"  id="org" >
                    <input type="hidden" name="description"  id="description" >
                    <input type="hidden" name="book_by"  value="<?=$_SESSION['department_name']?>">
                    <input type="hidden" name="role"  value="<?=$_SESSION['department_role']?>">
                    <input type="hidden" name="event_start"  id="event_started" >
                    <input type="hidden" name="event_end"  id="event_ended" >
                </form>
                    
                <h5 class="bold description">Do you want to Confirm your booking?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="confirm-form">Yes</button>
            </div>
        </div>
    </div>
</div>