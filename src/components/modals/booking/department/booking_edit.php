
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
                    <!-- Approved Toker -->

                    <!-- Event Name -->
                    <div class="row">
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6"> Event Name</label>
                                <input type="text" name="event_name" class="form-control" id="eventName" readonly>
                            </div>
                        </div>


                        <!-- venue -->
                        <div class="col">
                            <div class="mb-2">
                                <label class="h6">Venue</label>
                                <input type="text" name="venue_name" class="form-control" id="venueName" readonly>
                            </div>
                        </div>
                    </div>
                    <!-- Equipments Multiple Select -->
                    <div class="form-group">
                        <label class="h6">Equipments</label>
                        <input type="text" name="venue_name" class="form-control" id="equipments" readonly>
                    </div>


                    <!-- Equipments Multiple Select -->
                    <div class="form-group">
                        <label class="h6">Update Equipments</label>
                            <select class="select2bs4" name="equipments[]" multiple="multiple"  >
                            <option value="" >None</option>
                                <?php displayEquipmentOptions($pdo) ?>
                            </select>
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




