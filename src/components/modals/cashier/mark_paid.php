<!-- Paid customer booking-->
<div class="modal fade" id="cashierMark_paid" tabindex="-1" role="dialog" aria-labelledby="Paidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Paidbooking"><b>Confirm Paid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/paid_booking.php"
                    id="Paid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="paid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Are you sure you want to mark this booking as 'Paid'?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-primary btn-sm" form="Paid-booking-form">Confirm</button>
            </div>
        </div>
    </div>
</div>