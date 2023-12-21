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
                    <div class="text-secondary" style="font-size: 0.9rem;">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($history['role']) ?>
                    </div>
                    <div style="color: #000; font-size: 1.1rem; margin: 0.4rem 0">
                        <i class="bi bi-chat-right-text"></i> 
                        <?= htmlspecialchars($history['message']) ?>
                    </div>
                    <div class="text-secondary" style="font-size: 0.9rem;">
                        <i class="bi bi-calendar-event"></i>
                        <?= htmlspecialchars(date('M. d, Y | h:i A', strtotime($history['created_at']))) ?> 
                        <!-- | <a href="">Details</a> -->
                    </div>
                    <hr>
                <?php endforeach; ?>
            <?php else: ?>
                <h5>The history is empty.</h5>
            <?php endif; ?>
        </div>
    </div>
</section>