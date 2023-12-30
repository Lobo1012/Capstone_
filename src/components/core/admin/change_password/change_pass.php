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

// Reset admin password.
function adminPasswordReset($pdo, $new_pass, $email): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE admin
            SET password = :password
            WHERE email = :email;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Check if password update was successful
        if ($stmt->rowCount() > 0) {
            // Delete row from password_reset_temp table
            $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
            $stmt = $pdo->prepare($delete_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return true;
        }
        
        return false;
    } catch (Exception $e) {
        throw new Exception('Reset admin password failed. Error: ' . $e->getMessage());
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

// Reset customer password.
function customerPasswordReset($pdo, $new_pass, $email): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE customers
            SET password = :password
            WHERE email = :email;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Check if password update was successful
        if ($stmt->rowCount() > 0) {
            // Delete row from password_reset_temp table
            $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
            $stmt = $pdo->prepare($delete_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Reset customer password failed. Error: ' . $e->getMessage());
    }
}

// Reset department password.
function departmentPasswordReset($pdo, $new_pass, $email): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE department_users
            SET password = :password
            WHERE email = :email;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Check if password update was successful
        if ($stmt->rowCount() > 0) {
            // Delete row from password_reset_temp table
            $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
            $stmt = $pdo->prepare($delete_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Reset department password failed. Error: ' . $e->getMessage());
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

// Reset approver password.
function approverPasswordReset($pdo, $new_pass, $email): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE approvers
            SET password = :password
            WHERE email = :email;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Check if password update was successful
        if ($stmt->rowCount() > 0) {
            // Delete row from password_reset_temp table
            $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
            $stmt = $pdo->prepare($delete_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Reset approver password failed. Error: ' . $e->getMessage());
    }
}

// Update cashier password.
function cashierPasswordUpdate($pdo, $new_pass, $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE cashiers
            SET password = :password
            WHERE cashier_id = :id;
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
        throw new Exception('Update cashier password failed. Error: ' . $e->getMessage());
    }
}

// Reset cashier password.
function cashierPasswordReset($pdo, $new_pass, $email): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE cashiers
            SET password = :password
            WHERE email = :email;
        SQL;
        
        $hash = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Check if password update was successful
        if ($stmt->rowCount() > 0) {
            // Delete row from password_reset_temp table
            $delete_query = "DELETE FROM password_reset_temp WHERE email = :email";
            $stmt = $pdo->prepare($delete_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return true;
        }

        return false;
    } catch (Exception $e) {
        throw new Exception('Reset cashier password failed. Error: ' . $e->getMessage());
    }
}