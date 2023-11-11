<!--Edit Equipments -->
<div class="modal fade" id="editEquipment_modal" tabindex="-1" role="dialog" aria-labelledby="editequipment" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="editEquipmenttype"><b>Edit Equipment<b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/equipments/equipments_edit.php" id="edit-form" method="POST" enctype="multipart/form-data">
                    <!-- Hidden ID -->
                    <input type="hidden" name="equipment-id" class="id">

                    <!-- Equipment name input -->
                    <div class="form-group">
                        <label class="h6" for="name_">Equipment</label>
                        <input type="text" name="equipment" id="name_" class="form-control" placeholder="Equipment Name">
                    </div>

                    <!-- Equipment Price input -->
                    <div class="form-group">
                        <label class="h6" for="price_">Price</label>
                        <input type="number" name="price" id="price_" class="form-control" placeholder="Enter Price">
                    </div>
                </form>
            </div>
                    
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="edit-form">Update</button>
            </div>
        </div>
    </div>
</div>