<!-- Booking Confirmation Modal -->
<div class="modal fade" id="customerBookPaymentModal" tabindex="-1" role="dialog" aria-labelledby="ApproveRequest"aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ApproveRequest"><b>Booking Confirmation</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/booking_confirm.php" id="confirm-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="text" name="booking_id" class="id">

                    <input type="text" name="venue_name"  id="bookVenueName" >

                    <input type="text" name="equipments"  id="bookEquipments" >

                    <input type="text" name="event_name"  id="bookEventName" >

                    <input type="text" name="eventType"  id="bookEventType" >

                    <input type="text" name="organization"  id="bookOrg" >

                    <input type="text" name="description"  id="description" >

                    <input type="text" name="book_by"  value="<?= $_SESSION['customer_name'] ?>">

                    <input type="text" name="role"  value="<?= $_SESSION['customer_role'] ?>">

                    <input type="text" name="event_start"  id="bookEventStart" >

                    <input type="text" name="event_end"  id="bookEventEnd" >
                </form>
                    
                <h5 class="bold description">Do you want to confirm your booking?</h5>
            </div>
                
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Confirm Button -->
                <button class="btn btn-primary btn-sm" form="confirm-form">Confirm</button>
            </div>
        </div>
    </div>
</div>