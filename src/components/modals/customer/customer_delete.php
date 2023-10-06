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
                    <input type="hidden" name="delete_id" id="delete_id">

                    <input type="hidden" name="fname" id="fname">

                    <input type="hidden" name="lname" id="lname">

                    <input type="hidden" name="email" id="email">

                    <input type="hidden" name="contact" id="contact">

                    <input type="hidden" name="password" id="password">

                    <h4> Do you want to Delete this Data ??</h4>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal"> NO </button>
                    <button class="btn btn-danger"> Yes !! Delete it. </button>
                </div>
            </form>
        </div>
    </div>
</div>