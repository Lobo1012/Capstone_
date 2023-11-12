<?php

declare(strict_types=1);

// Update admin password.
function adminPasswordUpdate($pdo, $new_pass, $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE admin
            SET password = :password
            WHERE admin_id = :id;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update admin password failed. Error: ' . $e->getMessage());
    }
}

// Update customer password.
function customerPasswordUpdate($pdo, $new_pass, $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE customers
            SET password = :password
            WHERE customer_id = :id;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update customer password failed. Error: ' . $e->getMessage());
    }
}

// Update department password.
function departmentPasswordUpdate($pdo, $new_pass, $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE department_users
            SET password = :password
            WHERE department_id = :id;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update department password failed. Error: ' . $e->getMessage());
    }
}

// Update approver password.
function approverPasswordUpdate($pdo, $new_pass, $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE approvers
            SET password = :password
            WHERE approver_id = :id;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update approver password failed. Error: ' . $e->getMessage());
    }
}