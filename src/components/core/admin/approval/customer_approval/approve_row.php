<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    try {
        $query = "SELECT
        customer_requests.*,
        customers.first_name,
        customers.last_name
        FROM customer_requests
        INNER JOIN customers ON customer_requests.customer_id = customers.customer_id
        WHERE request_id = '$id'
        ";
        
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
