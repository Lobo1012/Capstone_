<!-- Add Equipments -->
<div class="modal fade" id="addEquipment_modal" tabindex="-1" role="dialog" aria-labelledby="Addequipment"aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEquipmenttype"><b>Add Equipment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/equipments/equipments_create.php" id="equipment_create" method="POST">
                    <!-- Equipment name input -->
                    <div class="form-group">
                        <label for="equipment" for="equipment">Equipment</label>
                        <input type="text" name="equipment" class="form-control" id="equipment" required>
                    </div>

                    <!-- Equipment price input -->
                    <div class="form-group">
                        <label for="price" for="price">Price</label>
                        <input type="number" name="price" class="form-control" id="price" required>
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Create button -->
                <button name="addequipment" class="btn btn-primary btn-sm" form="equipment_create">Create</button>
            </div>
        </div>
    </div>
</div>