<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../functions/redirect.php';
require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/customer_profile_validate.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $old_password = $_POST['old-password'];
    $new_password = $_POST['new-password'];
    $customer_id = $_POST['customer_id'];
    
    $error = customerValidator($pdo, $first_name, $last_name, $email,  $phone, $address, $old_password, $new_password, $customer_id);

    if ($error > 0) {
        redirectWithMessage('login-error', strval($error), '../../../../customer/my-account.php');
    } else {
        try {
            $pdo->beginTransaction();
    
            $stmt = $pdo->prepare(
                <<<SQL
                    UPDATE customers 
                    SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, address = :address 
                    WHERE customer_id = :customer_id
                SQL
            );
    
            $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
            $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
    
            if ($stmt->execute()) {
                $pdo->commit();
                redirectWithMessage('data_success', 'Profile updated!', '../../../../customer/my-account.php');
            }
        } catch (PDOException $e) {
            $pdo->rollback();
            throw new Exception('Profile update failed. Error: ' . $e->getMessage());
        }
    }

    $pdo = null;
}