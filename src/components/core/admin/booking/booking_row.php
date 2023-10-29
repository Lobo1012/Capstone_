<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT * FROM schedule WHERE schedule_id = :schedule_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':schedule_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Schedules not found.');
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