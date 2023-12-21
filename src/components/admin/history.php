<!-- History header -->
<section class="content-header" style="width: 70%; margin: 0 auto;">
    <div class="container-fluid">
        <h3>History</h3>
    </div>
</section>

<!-- History content -->
<section class="content" style="width: 70%; margin: 0 auto;">
    <div class="container-fluid">
        <div class="col-12">
            <?php if (count(getHistory($pdo)) > 0): ?>
                <?php foreach(getHistory($pdo) as $history): ?>
                    <div class="text-secondary" style="font-size: 0.9rem; display: flex; justify-content: space-between;">
                        <div><?= htmlspecialchars($history['role']) ?></div>
                        <div data-toggle="modal" data-target="#detailsModal<?= $history['history_id'] ?>" style="font-size: 1.1rem; cursor: pointer">
                            <i class="bi bi-x-lg"></i>
                            <!-- <form action="../components/core/admin/history/history_delete.php" method="post">
                                <input type="hidden" name="delete-id" value="<?php htmlspecialchars($history['history_id']) ?>">
                                <button style="background: none; border: none; padding: 0; cursor: pointer; font-size: 1.1rem;">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form> -->
                        </div>
                    </div>
                    <div style="font-size: 1.1rem; margin: 0.4rem 0">
                        <?= htmlspecialchars($history['message']) ?>
                    </div>
                    <div class="text-secondary" style="font-size: 0.9rem;">
                        <?= htmlspecialchars(date('M. d, Y | h:i A', strtotime($history['created_at']))) ?> 
                    </div>
                    <hr>

                    <!-- History delete modal -->
                    <div class="modal fade" id="detailsModal<?= $history['history_id'] ?>" tabindex="-1" role="dialog" aria-labelledby="delete-history" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document" >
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
                <?php endforeach; ?>
            <?php else: ?>
                <h5>The history is empty.</h5>
            <?php endif; ?>
        </div>
    </div>
</section>