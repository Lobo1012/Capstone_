<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT * FROM department_users WHERE department_id = :department_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Department user\'s not found.');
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