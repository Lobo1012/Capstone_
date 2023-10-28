<?php

declare(strict_types=1);

/**
 * Fetch approvers.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the approvers if the users fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayApprover(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM approvers;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch venue query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update Approver.
 * 
 * @param object $pdo The database connection.
 * @param int $id The hidden id of the form.
 * @param string $firstname The firstname input.
 * @param string $lastname The lastname input.
 * @param string $email The email input.
 * @param string $phone The phone datetime.
 *
 * @return bool Returns true if the booking creation is successful, otherwise false.
 * @throws Exception If there was an error querying the database.
 */
function updateApprover(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE approvers
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone
            WHERE approver_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update approver query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archive the deleted approver account.
 *
 * @param object $pdo The database connection.
 * @param string $approver_id The hidden approver_id input.
 * @param string $first_name The hidden first name input.
 * @param string $last_name The hidden last name input.
 * @param string $email The hidden email input.
 * @param string $phone The hidden phone input.
 * @param string $password The hidden password input.
 * @param string $status The hidden status input.
 * 
 * @return bool Return true if approver account archive successfully, else return false.
 * @throws Exception If there was an error querying the database.
 */
function archiveDeletedApprover(
    object $pdo, 
    int $approver_id, 
    string $first_name, 
    string $last_name, 
    string $email, 
    string $phone, 
    string $password,
    string $status
): bool {
    try {
        $pdo->beginTransaction();

        $account_type = 'approver';
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, first_name, last_name, email, phone, password, status)
            VALUES (:account_type, :first_name, :last_name, :email, :phone, :password, :status);
        SQL;

        // Insert data into archive accounts
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':account_type', $account_type, PDO::PARAM_STR);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM approvers WHERE approver_id = :approver_id;';

        // Delete the approver account.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':approver_id', $approver_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $pdo->commit();
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive approver account query failed. Error: ' . $e->getMessage());
    }
}