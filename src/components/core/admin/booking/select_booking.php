<?php 
// Selected venue ID
if (isset($_GET['selected_venue'])) {
    $_SESSION['selected_venue'] = $_GET['selected_venue'];
} else {
    $_SESSION['selected_venue'] = null;
}
