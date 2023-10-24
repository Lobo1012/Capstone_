<!-- Add Equipments -->
<div class="modal fade" id="addEquipment_modal" tabindex="-1" role="dialog" aria-labelledby="Addequipment"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addEquipmenttype"><b> Add Equipment</b></h4>
                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/equipments/equipments_create.php" id="equipment_create" method="POST">
                    <!-- Equipment name -->
                    <div class="form-group">
                        <label> Equipments </label>
                        <input type="text" name="equipment" id="equipment" class="form-control" placeholder="Equipment name">
                    </div>

                    <!-- Equipment Price -->
                    <div class="form-group">
                        <label> Price </label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="Enter Price">
                    </div>

                    <!-- Equipment Photo -->
                    <div class="form-group">
                        <label>Equipment Photo</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                    </div>
                </form>               
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal"> Close</button>
                <!-- Create button -->
                <button name="addequipment" class="btn btn-primary btn-sm" form="equipment_create">Create</button>
            </div>
        </div>
    </div>
</div>