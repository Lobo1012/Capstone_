<?php if (isset($_SESSION['message'])): ?>
    <div class="alert_message"><?= $_SESSION['message']; ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>