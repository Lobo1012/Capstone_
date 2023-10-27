<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('SELECT * FROM customers WHERE customer_id = :customer_id;');
        $stmt->bindParam(':customer_id', $_POST['id'], PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->fetch()) {
            $pdo->commit();
            echo json_encode($row);
        }
    } catch (Exception $e) {
        $pdo->rollback();
        throw new Exception('Get profile data failed. Error: ' . $e->getMessage());
    }

    $pdo = null;
}