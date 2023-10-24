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
        throw new Exception('Fetch Venue Query Failed. Error: ' . $e->getMessage());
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
function updateCustomer(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE customers
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone
            WHERE customer_id = :id;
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
        throw new Exception('Update Customer Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archice the deleted user.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param string $password The password input.
 * 
 * @return bool Return true if login successful, else return false.
 * @throws Exception If there was an error querying the database.
 */
function archiveDeletedCustomer(
    object $pdo, 
    int $user_id, 
    string $first_name, 
    string $last_name, 
    string $email, 
    string $phone, 
    string $password
): bool {
    try {
        $create_query = <<<'SQL'
            INSERT INTO deleted_users (first_name, last_name, email, phone, password)
            VALUES (:first_name, :last_name, :email, :phone, :password);
        SQL;

        // Insert the user information into the deleted_users table.
        $stmt = $pdo->prepare($create_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM customer WHERE id = :id;';

        // Delete the user from the users table.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete User Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Retrieve an customer's data by their ID and return it as a JSON response.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The ID of the customer to retrieve.
 *
 * @return string A JSON-encoded response containing the customer's data or an error message.
 */
function getCustomerByIdAndReturnJson(object $pdo, int $id): string {
    try {
        $query = 'SELECT * FROM customers WHERE customer_id = :customer_id;';
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':customer_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Customers not found!');
        }

        return json_encode($row);
    } catch (Exception $e) {
        return json_encode([
            'error' => $e->getMessage()
        ]);
    }
}