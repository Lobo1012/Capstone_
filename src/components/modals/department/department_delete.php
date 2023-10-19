<!-- Department account delete -->
<div class="modal fade" id="deleteDeptmodal" tabindex="-1" role="dialog" aria-labelledby="DeleteDepartment"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteDepartment"> Delete Department Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="../components/core/admin/department/department_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" class="id">
                    
                    <h4> Do you want to delete this data? </h4>
                </div>
                
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-default btn-sm" data-dismiss="modal"> Cancel</button>
                    <!-- Yes Button -->
                    <button class="btn btn-danger btn-sm"> Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>