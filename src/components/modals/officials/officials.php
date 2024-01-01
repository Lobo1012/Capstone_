<!-- Officials -->
<div class="modal fade" id="officialsmodal" tabindex="-1" role="dialog" aria-labelledby="officials" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="officials"><b>Officials</b></h4>
            </div>

            <?php
                // Check if officials data exists
                if ($official) {
                    $igp = $official['igp'];
                    $campus_director = $official['campus_director'];
                    $recommending_approval = $official['recommending_approval'];
                } 
            ?>

            <div class="modal-body">
                <form action="../components/core/admin/officials/officials_edit.php" id="officialsForm" method="POST">
                    <!-- IGP -->
                    <div class="mb-2">
                        <label class="h6" for="igp">IGP</label>
                        <input type="text" name="igp" class="form-control" id="igp" value="<?= htmlspecialchars($igp) ?>" required>
                    </div>

                    <!-- Campus director -->
                    <div class="mb-2">
                        <label class="h6" for="campus_director">Campus director</label>
                        <input type="text" name="campus_director" class="form-control" id="campus_director" value="<?= htmlspecialchars($campus_director) ?>" required>
                    </div>

                    <!-- Recommending Approval -->
                    <div class="mb-2">
                        <label class="h6" for="recommending_approval">Recommending Approval</label>
                        <input type="text" name="recommending_approval" class="form-control" id="recommending_approval" value="<?= htmlspecialchars($recommending_approval) ?>" required>
                    </div>
                </form>            
            </div>
            
            <div class="modal-footer">
                <!-- Close button -->
                <button class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <!-- Update button -->
                <button class="btn btn-primary btn-sm" form="officialsForm">Update</button>
            </div>
        </div>
    </div>
</div>