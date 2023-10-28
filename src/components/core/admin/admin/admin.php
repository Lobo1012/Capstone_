<?php

/**
 * Fetch Admins.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the admin if the admin fetch is successful, otherwise empty array.
 * @throws Exception If there was an error querying the database.
 */
function displayAdmin(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM admin;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch admin query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update admin.
 * 
 * @param object $pdo The database connection.
 * @param int $id The hidden id of the form.
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The contact number input.
 *
 * @return bool Returns true if the admin edit is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateAdmin(object $pdo, string $username, string $email, string $phone, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE admin
            SET username = :username, email = :email, phone = :phone
            WHERE admin_id = :admin_id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':admin_id', $id, PDO::PARAM_INT);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update admin query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archive the deleted admin account.
 *
 * @param object $pdo The database connection.
 * @param string $approver_id The hidden approver_id input.
 * @param string $username The hidden username input.
 * @param string $email The hidden email input.
 * @param string $phone The hidden contact number input.
 * @param string $password The hidden password input.
 * @param string $status The hidden status input.
 * 
 * @return bool Return true if approver account archive successfully, else return false.
 * @throws Exception If there was an error querying the database.
 */
function archiveDeletedAdmin(
    object $pdo, 
    int $approver_id, 
    string $username, 
    string $email, 
    string $phone, 
    string $password,
    string $status
): bool {
    try {
        $pdo->beginTransaction();

        $account_type = 'admin';
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, username, email, phone, password, status)
            VALUES (:account_type, :username, :email, :phone, :password, :status);
        SQL;

        // Insert data into archive accounts
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':account_type', $account_type, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM admin WHERE admin_id = :admin_id;';

        // Delete the admin account.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':admin_id', $approver_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $pdo->commit();
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive admin account query failed. Error: ' . $e->getMessage());
    }
}