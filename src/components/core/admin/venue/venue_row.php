<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/venue.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT * FROM venues WHERE venue_id = '$id'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Venue not found.');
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