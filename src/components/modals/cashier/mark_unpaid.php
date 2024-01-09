<!-- Unpaid customer booking-->
<div class="modal fade" id="cashierMark_unpaid" tabindex="-1" role="dialog" aria-labelledby="Unpaidbooking"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="Unpaidbooking"><b>Unpaid booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/customer/unpaid_booking.php"
                    id="Unpaid-booking-form" method="POST">
                    <!-- Hidden Id -->
                    <input type="hidden" name="unpaid_id" class="id" >
                    <input type="hidden" name="customer_id" class="booker_id">
                </form>

                <h5 class="bold description">Do you want to mark as 'Unpaid' this booking?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="Unpaid-booking-form">Unpaid</button>
            </div>
        </div>
    </div>
</div>