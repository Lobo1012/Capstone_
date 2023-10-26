<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            <<<SQL
                UPDATE customers 
                SET first_name = :fname, last_name = :lname, email = :email, phone = :phone, address = :address 
                WHERE customer_id = :customer_id
            SQL
        );

        $stmt->bindParam(':fname', $_POST['firstname'], PDO::PARAM_STR);
        $stmt->bindParam(':lname', $_POST['lastname'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $_POST['email'], PDO::PARAM_STR);
        $stmt->bindParam(':phone', $_POST['phone'], PDO::PARAM_STR);
        $stmt->bindParam(':address', $_POST['address'], PDO::PARAM_STR);
        $stmt->bindParam(':customer_id', $_SESSION['customer_id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $pdo->commit();
            redirectWithMessage('data_success', 'Profile updated!', '../../../../customer/my-account.php');
        }
    } catch (PDOException $e) {
        $pdo->rollback();
        throw new Exception('Profile update failed. Error: ' . $e->getMessage());
    }

    $pdo = null;
}