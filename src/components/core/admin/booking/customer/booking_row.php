<?php

require_once __DIR__ . '/../../../functions/session.php';
require_once __DIR__ . '/../../../../../database/conn.php';
require_once __DIR__ . '/booking.php';


if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT bookings.*, customer_requests.*
        FROM bookings
        INNER JOIN customer_requests
        ON bookings.customerRequest_id = customer_requests.request_id
        WHERE customerRequest_id = :customerRequest_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customerRequest_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Bookings not found.');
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