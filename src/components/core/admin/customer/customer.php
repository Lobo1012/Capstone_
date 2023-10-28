<?php

declare(strict_types=1);

/**
 * Fetch customers.
 *
 * @param object $pdo The database connection.
 * 
 * @return array Returns the customers if the users fetch is successful, otherwise 0.
 * @throws Exception If there was an error querying the database.
 */
function displayCustomer(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM customers;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch customer query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update customer.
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
function updateCustomer(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone, string $address): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE customers
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, address = :address
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update customer query failed. Error: ' . $e->getMessage());
    }
}

function archiveDeletedCustomer(
    object $pdo,
    string $first_name,
    string $last_name,
    string $email,
    string $phone,
    string $address,
    string $password,
    string $status,
    float $fees,
    float $balance,
    string $last_request,
    int $user_id
): bool {
    $account_type = 'customer';

    try {
        $pdo->beginTransaction();

        $create_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, first_name, last_name, email, phone, address, password, status, fees, balance, last_request)
            VALUES (:account_type, :first_name, :last_name, :email, :phone, :address, :password, :status, :fees, :balance, :last_request);
        SQL;

        // Insert the customer information into the archive accounts table.
        $stmt = $pdo->prepare($create_query);
        $stmt->bindParam(':account_type', $account_type, PDO::PARAM_STR);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':fees', $fees, PDO::PARAM_STR);
        $stmt->bindParam(':balance', $balance, PDO::PARAM_STR);
        $stmt->bindParam(':last_request', $last_request, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM customers WHERE customer_id = :customer_id;';

        // Delete the customer account from the customers table.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':customer_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $pdo->commit();
            return true;
        }
        return false;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Archive customer account query failed. Error: ' . $e->getMessage());
    }
}