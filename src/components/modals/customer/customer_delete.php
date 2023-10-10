<!-- Customr account delete -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="DeleteCustomer"aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="DeleteCustomer"> Delete Customer Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="../components/core/admin/customer/customer_delete.php" method="POST">
                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="delete_id" id="delete_id">
                    <!-- Hidden first name -->
                    <input type="hidden" name="fname" id="delete_fname">
                    <!-- Hidden last name -->
                    <input type="hidden" name="lname" id="delete_lname">
                    <!-- Hidden email -->
                    <input type="hidden" name="email" id="delete_email">
                    <!-- Hidden contact -->
                    <input type="hidden" name="contact" id="delete_contact">
                    <!-- Hidden password -->
                    <input type="hidden" name="password" id="delete_password">
                    <h4> Do you want to delete this Data? </h4>
                </div>
                <div class="modal-footer">
                    <!-- No button -->
                    <button class="btn btn-secondary" data-dismiss="modal"> NO </button>
                    <!-- Yes Button -->
                    <button class="btn btn-danger"> Yes !! Delete it. </button>
                </div>
            </form>
        </div>
    </div>
</div>