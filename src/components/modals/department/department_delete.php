<!-- Department account delete -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCustomer"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteDepartment"> Delete Department Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/department/department_delete.php" id="department_delete" method="POST">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" id="delete_id">
                    <!-- Hidden first name -->
                    <input type="hidden" name="fname" id="fname">
                    <!-- Hidden last name -->
                    <input type="hidden" name="lname" id="lname">
                    <!-- Hidden Email -->
                    <input type="hidden" name="email" id="email">
                    <!-- Hidden Contact -->
                    <input type="hidden" name="contact" id="contact">
                    <!-- Hidden Password -->
                    <input type="hidden" name="password" id="password">
                    <h4> Do you want to Delete this Data? </h4>
                </form>
            </div>
            
            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-secondary" data-dismiss="modal"> NO </button>
                <!-- Yes button -->
                <button class="btn btn-danger" form="department_delete"> Yes !! Delete it. </button>
            </div>
        </div>
    </div>
</div>