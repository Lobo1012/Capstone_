<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/equipments.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = 'SELECT * FROM equipments WHERE equipment_id = :equipment_id;';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':equipment_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Equipment not found.');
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