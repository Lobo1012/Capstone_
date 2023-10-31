<!-- Add Equipments -->
<div class="modal fade" id="addEquipment_modal" tabindex="-1" role="dialog" aria-labelledby="Addequipment"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEquipmenttype"><b>Add Equipment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/equipments/equipments_create.php" id="equipment_create" method="POST" enctype="multipart/form-data">
                    <!-- Equipment name -->
                    <div class="form-group">
                        <label for="equipment">Equipment Name</label>
                        <input type="text" name="equipment" id="equipment" class="form-control" required>
                    </div>

                    <!-- Equipment Price -->
                    <div class="form-group">
                        <label for="price">Equipment Price</label>
                        <input type="number" name="price" id="price" class="form-control" required>
                    </div>

                    <!-- Equipment Photo -->
                    <div class="form-group">
                        <label for="file">Equipment Photo</label>
                        <div class="custom-file">
                            <input type="file" name="image"  id="file" class="form-control custom-file-input" required>
                            <label class="custom-file-label" for="file">Select Photo</label>
                        </div>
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