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

function displayDepartmentsInfo(object $pdo): void {
    try {
        // Iterates over the department users lists and displays them in a table.
        foreach (displayDepartments($pdo) as $department) {
            echo '<tr>';
            echo '<td>' . $department['department_id'] . '</td>';
            echo '<td>' . $department['first_name'] . '</td>';
            echo '<td>' . $department['last_name'] . '</td>';
            echo '<td>' . $department['email'] . '</td>';
            echo '<td>' . $department['phone'] . '</td>';
            echo '<td>image</td>';
            echo '<td>' . $department['department_name'] . '</td>';
            echo '<td>' . $department['role'] . '</td>';

            // Checks the status of the department users and displays a badge with the corresponding color.
            if ($department['status'] === 'active') {
                echo '<td><span class=\'badge badge-success\'>' . $department['status'] . '</span></td>';
            }elseif ($department['status'] === 'inactive') {
                echo '<td><span class=\'badge badge-danger\'>' . $department['status'] . '</span></td>';
            }
            echo '<td>
                    <button class="btn btn-secondary btn-sm department_details"><i class="bi bi-search"></i></button>
                    <button class="btn btn-primary btn-sm editdepartmentbtn"><i class="bi bi-pen-fill"></i></button>
                    <button class="btn btn-danger btn-sm deletedepartment_acc"><i class="bi bi-trash-fill"></i></button>
                </td>';
            echo '</tr>';
        }
    } catch (Exception $e) {
        throw new Exception('Fetch department Data Failed. error: ' . $e->getMessage());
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
function archiveDeletedApprover(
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
        
        $insert_query = <<<'SQL'
            INSERT INTO archive_accounts (account_type, first_name, last_name, email, phone, password, department_name, status)
            VALUES (:account_type, :first_name, :last_name, :email, :phone, :password, :department_name, :status);
        SQL;

        // Insert the approver account into archive_accounts table.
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

        $delete_query = 'DELETE FROM approvers WHERE approver_id = :approver_id;';

        // Delete the department account.
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':approver_id', $department_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Archive Department Account Query Failed. Error: ' . $e->getMessage());
    }
}