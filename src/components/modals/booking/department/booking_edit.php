<!-- Customer event book form -->
<div class="modal fade" id="deptbookEditModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><b>Edit Booking</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/booking/department/booking_edit.php" class="form-horizontal" id="bookedit-form" method="POST" autocomplete="on">
                    <!-- Hidden ID -->
                    <input type="hidden" class="id" name="equipment_id">

                    <!-- Event name input -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="eventName" readonly>
                            </div>
                        </div>

                        <!-- venue input -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6" for="venueName">Venue</label>
                                <input type="text" name="venue_name" class="form-control" id="venueName" readonly>
                            </div>
                        </div>
                    </div>
                    <!-- Equipments multiple select -->
                    <div class="form-group">
                        <label class="h6" for="equipments">Equipments</label>
                        <input type="text" name="venue_name" class="form-control" id="equipments" readonly>
                    </div>


                    <!-- Equipments Multiple Select -->
                    <div class="form-group">
                        <label class="h6" for="update-equipments">Update Equipments</label>
                        <select class="select2bs4" name="equipments[]" id="update-equipments" multiple="multiple"  >
                            <option value="" >None</option>
                            <?php displayEquipmentOptions($pdo) ?>
                        </select>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm pull-left" data-dismiss="modal">Close</button>
                <!-- book button -->
                <button class="btn btn-primary btn-sm" form="bookedit-form">Update</button>
            </div>
        </div>
    </div>
</div>