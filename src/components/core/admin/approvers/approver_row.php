<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $query = "SELECT * FROM approvers WHERE approver_id = :approver_id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':approver_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Approvers not found.');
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