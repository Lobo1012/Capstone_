<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/../../functions/admin_session.php';

// Function to get the count of is_viewed notifications
function getIsViewedCount() {
    global $pdo;

    // Get department_id from session, or use 0 if not set
    $department_id = isset($_SESSION['department_id']) ? $_SESSION['department_id'] : 0;

    // No need to explicitly check for null, as 0 will handle both cases

    $query = "SELECT COUNT(*) AS count FROM notifications WHERE is_viewed = 0 AND department_id = :department_id";

    try {
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id);
        $stmt->execute();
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
    $department_id = $_SESSION['department_id'];

    $query = "UPDATE notifications SET is_viewed = 1 WHERE department_id = :department_id";

    try {
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $department_id);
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
