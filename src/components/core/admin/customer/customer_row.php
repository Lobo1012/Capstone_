<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../Database/conn.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT * FROM customers WHERE customer_id = '$id'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Customers not found');
        }

        echo json_encode($row);
    } catch (Exception $e) {
        echo json_encode([
            'error' => $e->getMessage()
        ]);
    }

    // Close the database connection.
    $pdo = null;
}

?>
