<!-- History delete modal -->
<div class="modal fade" id="detailsModal<?= $history['history_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="delete-history" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="delete-history"><b>Delete History</span></span></b></h4>
            </div>

            <div class="modal-body">
                <form action="../components/core/admin/history/history_delete.php" id="delete-form" method="post">
                    <input type="hidden" name="delete-id" value="<?= htmlspecialchars($history['history_id']) ?>">
                </form>
                <h5 class="bold description">Are you sure you want to delete this history?</h5>
            </div>

            <div class="modal-footer">
                <!-- No button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Yes Button -->
                <button class="btn btn-danger btn-sm" form="delete-form">Delete</button>
            </div>
        </div>
    </div>
</div>