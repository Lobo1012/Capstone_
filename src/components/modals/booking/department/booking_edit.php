<!-- Edit Booking Modal -->
<div class="modal fade" id="deptbookEditModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/booking_edit.php" class="form-horizontal" id="bookedit-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="equipment_id">

                    <div class="row">
                        <!-- Event Name -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="eventName" readonly>
                            </div>
                        </div>

                        <!-- Venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venueName">Venue</label>
                                <input type="text" name="venue_name" class="form-control" id="venueName" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Equipments -->
                    <div class="form-group">
                        <label class="h6" for="equipments">Equipments</label>
                        <input type="text" name="venue_name" class="form-control" id="equipments" readonly>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- Save button -->
                <button class="btn btn-primary btn-sm" form="bookedit-form">Save Changes</button>
            </div>
        </div>
    </div>
</div>