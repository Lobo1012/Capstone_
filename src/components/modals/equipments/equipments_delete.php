<!-- Delete Equipments-->
<div class="modal fade" id="deleteEquipment_modal" tabindex="-1" role="dialog" aria-labelledby="Deleteequipment" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteEquipmenttype"><b>Delete Equipment</b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/equipments/equipments_delete.php" id="delete-form" method="POST">
                    <input type="hidden" name="delete-id" class="id" value="<?= htmlspecialchars($admin['equipment_id']) ?>">
                </form>

                <h5 class="bold description">Are you sure you want to delete <span id="display_equipment_name"></span>?</h5>
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                <!-- Delete button -->
                <button name="deleteequipment" class="btn btn-danger btn-sm" form="delete-form">Delete</button>
            </div>
        </div>
    </div>
</div>