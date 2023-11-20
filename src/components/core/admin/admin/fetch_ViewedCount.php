<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Function to get the count of is_viewed notifications
function getIsViewedCount() {
    global $pdo;

    $query = "SELECT COUNT(*) as count FROM approver_notifications WHERE is_viewed = 0";

    try {
        $stmt = $pdo->query($query);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'];
    } catch (PDOException $e) {
        return 0;
    }
}

// Handle the AJAX request
if (isset($_GET['action']) && $_GET['action'] === 'getIsViewedCount') {
    $count = getIsViewedCount();
    echo $count;
}

?>

<?php

// Function to update is_viewed value
function updateIsViewed() {
    global $pdo;

    try {
        // Update is_viewed to 1 for all notifications
        $query = "UPDATE approver_notifications SET is_viewed = 1";
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        // Return success message or any other response if needed
        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        // Handle errors
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// Handle the AJAX request
if (isset($_GET['action']) && $_GET['action'] === 'updateIsViewed') {
    updateIsViewed();
}

?>
