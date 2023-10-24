<?php

declare(strict_types=1);

/**
 * Update department.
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
function updateDepartmentUser(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone, string $dept_name): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE department_users
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, department_name = :department_name
            WHERE department_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':department_name', $dept_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update department Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update department.
 * 
 * @param object $pdo The database connection.
 *
 * @return array|null Returns an array, otherwise null.
 * @throws Exception If there was an error querying the database.
 */
function displayDepartments(object $pdo): array {
    try {
        $fetch_query = 'SELECT * FROM department_users;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        throw new Exception('Fetch Venue Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Archive the deleted department account.
 *
 * @param object $pdo The database connection.
 * @param string $department_id The hidden department_id input.
 * @param string $first_name The hidden first name input.
 * @param string $last_name The hidden last name input.
 * @param string $email The hidden email input.
 * @param string $phone The hidden phone input.
 * @param string $password The hidden password input.
 * @param string $department_name The hidden department name input.
 * @param string $status The hidden status input.
 * 
 * @return bool Return true if department account archive successfully, else return false.
 * @throws Exception If there was an error querying the database.
 */
function archiveDeletedDepartmentUser(
    object $pdo, 
    int $department_id, 
    string $first_name, 
    string $last_name, 
    string $email, 
    string $phone, 
    string $password,
    string $department_name,
    string $status
): bool {
    try {
        $account_type = 'department_user';
        $status = 'inactive';
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, first_name, last_name, email, phone, password, department_name, status)
            VALUES (:account_type, :first_name, :last_name, :email, :phone, :password, :department_name, :status);
        SQL;

        // Insert the department account into archive_accounts table.
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':account_type', $account_type, PDO::PARAM_STR);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':department_name', $department_name, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        $delete_query = 'DELETE FROM department_users WHERE department_id = :department_id;';

        // Delete the department account.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Archive Department Account Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Retrieve an department's data by their ID and return it as a JSON response.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The ID of the department to retrieve.
 *
 * @return string A JSON-encoded response containing the department's data or an error message.
 */
function getDepartmentByIdAndReturnJson(object $pdo, int $id): string {
    try {
        $query = 'SELECT * FROM department_users WHERE department_id = :department_id;';
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':department_id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {
            throw new Exception('Department user not found!');
        }

        return json_encode($row);
    } catch (Exception $e) {
        return json_encode([
            'error' => $e->getMessage()
        ]);
    }
}