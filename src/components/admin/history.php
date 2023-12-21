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
                        <div>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($history['history_id']) ?>">
                                <button style="background: none; border: none; padding: 0; cursor: pointer; font-size: 1.1rem;">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div style="font-size: 1.1rem; margin: 0.4rem 0">
                        <?= htmlspecialchars($history['message']) ?>
                    </div>
                    <div class="text-secondary" style="font-size: 0.9rem;">
                        <?= htmlspecialchars(date('M. d, Y | h:i A', strtotime($history['created_at']))) ?> 
                    </div>
                    <hr>
                <?php endforeach; ?>
            <?php else: ?>
                <h5>The history is empty.</h5>
            <?php endif; ?>
        </div>
    </div>
</section>