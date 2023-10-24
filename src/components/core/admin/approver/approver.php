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
        throw new Exception('Fetch Venue Query Failed. Error: ' . $e->getMessage());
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
        throw new Exception('Update Approver Query Failed. Error: ' . $e->getMessage());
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
        $account_type = 'approver';
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, first_name, last_name, email, phone, password, status)
            VALUES (:account_type, :first_name, :last_name, :email, :phone, :password, :status);
        SQL;

        // Insert the approver account into archive_accounts table.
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
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Archive Approver Account Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Retrieve an approver's data by their ID and return it as a JSON response.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The ID of the approver to retrieve.
 *
 * @return string A JSON-encoded response containing the approver's data or an error message.
 */
function getApproverByIdAndReturnJson(object $pdo, int $id): string {
    try {
        $query = 'SELECT * FROM approvers WHERE approver_id = :approver_id;';
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':approver_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Approvers not found!');
        }

        return json_encode($row);
    } catch (Exception $e) {
        return json_encode([
            'error' => $e->getMessage()
        ]);
    }
}