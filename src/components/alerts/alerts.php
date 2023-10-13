<?php if (isset($_SESSION['message'])): ?>
    <div class="alert_message"><?= $_SESSION['message']; ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php
        if (isset($_SESSION['error'])) {
          echo "
            <div class='alert alert-danger alert-dismissible pull-right'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              
              " . $_SESSION['error'] . "
            </div>
          ";
          unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              
              " . $_SESSION['success'] . "
            </div>
          ";
          unset($_SESSION['success']);
        }
?>