<!-- Confirm Unpaid booking Modal -->
<div class="modal fade" id="cashierMark_unpaid" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Confirm Unpaid Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unpaid_booking.php" id="Unpaid-booking-form" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="unpaid_id" class="id" >

                    <!-- Hidden Booker ID -->
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Are you sure you want to mark this booking as "Unpaid"?</h5>
            </div>

            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Unpaid Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Mark as Unpaid</button>
            </div>
        </div>
    </div>
</div>