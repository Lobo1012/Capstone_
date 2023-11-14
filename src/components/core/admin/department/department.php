<?php

declare(strict_types=1);

// Retrieves a list of department user data from the database.
function getDepartmentUsers(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM department_users;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department data failed. Error: ' . $e->getMessage());
    }
}

// Fetch department account that is active and inactive.
function getDepartmentActiveInactive(object $pdo): array {
    try {
        $get_query = "SELECT * FROM department_users WHERE status = 'active' OR status = 'inactive';";

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department data failed. Error: ' . $e->getMessage());
    }
}

// Fetch department account that is pending and rejected.
function getDepartmentPendingRejected(object $pdo): array {
    try {
        $get_query = "SELECT * FROM department_users WHERE status = 'pending' OR status = 'rejected';";

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department data failed. Error: ' . $e->getMessage());
    }
}

// Fetch department user row from the database.
function getDepartmentUserRow(object $pdo, int $dept_id): string {
    try {
        $get_query = 'SELECT * FROM department_users WHERE department_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $dept_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch department user row data failed. Error: ' . $e->getMessage());
    }
}

// Update department user data from the database.
function updateDepartmentUser(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $dept_name,
    int $dept_id
): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE department_users
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, department_name = :dept_name
            WHERE department_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':dept_name', $dept_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $dept_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update department user account failed. Error: ' . $e->getMessage());
    }
}

// Delete department user data from the database.
function deleteDepartmentUser(object $pdo, int $dept_id): bool {
    try {
        // Remove the Foreign Key Constraint Temporarily
        $remove_query = <<<'SQL'
            ALTER TABLE `department_requests`
            DROP FOREIGN KEY FK_DepartmentRequests;
        SQL;

        $stmt = $pdo->prepare($remove_query);
        $stmt->execute();

        // Delete the Customer Row
        $delete_query = <<<'SQL'
            DELETE FROM department_users
            WHERE department_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $dept_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            // Recreate the Foreign Key Constraint
            $recreate_query = <<<'SQL'
                ALTER TABLE `department_requests`
                ADD CONSTRAINT FK_DepartmentRequests
                FOREIGN KEY (`department_id`) REFERENCES `department_users`(`department_id`);
            SQL;
            
            $stmt = $pdo->prepare($recreate_query);
            $stmt->execute();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete department user account failed. Error: ' . $e->getMessage());
    }
}

// Displays an HTML table of department user information.
function displayDepartmentUsersTable(object $pdo): void {
    foreach (getDepartmentActiveInactive($pdo) as $department) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($department['department_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($department['first_name']) . ' ' . htmlspecialchars($department['last_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($department['email']) . '</p></td>';

            if ($department['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/department/' . htmlspecialchars(strval($department['department_id'])) . '/' . htmlspecialchars($department['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Department"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="manage-account-img shadow" id="venue-image" style="cursor:pointer" height="30" width="30" alt="Department"></td>';
            }

            if ($department['status'] === 'active') {
                echo '<td><p class="small"><span class="badge badge-success">' . htmlspecialchars(ucfirst($department['status'])) . '</span></p></td>';
            } elseif ($department['status'] === 'inactive') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($department['status'])) . '</span></p></td>';
            }

            echo '<td>
                <button class="btn btn-secondary btn-sm department_details" data-id="' . $department['department_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button class="btn btn-primary btn-sm editDepartmentbtn" data-id="' . $department['department_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteDepartment_acc" data-id="' . $department['department_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}

// Displays an HTML table of department user information.
function displayDepartmentRequestAccountsTable(object $pdo): void {
    foreach (getDepartmentPendingRejected($pdo) as $department) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($department['department_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($department['first_name']) . ' ' . htmlspecialchars($department['last_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($department['email']) . '</p></td>';

            if ($department['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/department/' . htmlspecialchars(strval($department['department_id'])) . '/' . htmlspecialchars($department['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Department"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="manage-account-img shadow" id="venue-image" style="cursor:pointer" height="30" width="30" alt="Department"></td>';
            }

            if ($department['status'] === 'pending') {
                echo '<td><p class="small"><span class="badge badge-warning">' . htmlspecialchars(ucfirst($department['status'])) . '</span></p></td>';
            } elseif ($department['status'] === 'rejected') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($department['status'])) . '</span></p></td>';
            }

            echo '<td>
                <button class="btn btn-secondary btn-sm department_details" data-id="' . $department['department_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button  class="btn btn-primary btn-sm approve departmentApproveBtn" data-id="' . $department['department_id'] . '" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                <button  class="btn btn-danger btn-sm approve departmentDisapproveBtn" data-id="' . $department['department_id'] . '" title="Disapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteDepartment_acc" data-id="' . $department['department_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}


// Get department full name.
function getDepartmentName(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['first_name'] . ' ' . $department['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get Department name failed. Error: ' . $e->getMessage());
    }
}

// Gets department email.
function getDepartmentEmail(object $pdo, int $department_id): string {
    try {
        $get_query = 'SELECT email FROM department_users WHERE department_id = :department_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':department_id', $department_id);

        if ($stmt->execute()) {
            $department = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($department) {
                return $department['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get Department email failed. Error: ' . $e->getMessage());
    }
}

//Department account request approve
function approveDepartmentAccountRequest(object $pdo, int $department_id): bool {
    $new_status = 'active';
    try {    
        $update_query = <<<'SQL'
            UPDATE department_users
            SET status = :new_status
            WHERE department_id = :department_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_success = $stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving Department request account failed. Error: ' . $e->getMessage());
    }
}

//Department account request reject
function rejectDepartmentAccountRequest(object $pdo, int $department_id): bool {
    $new_status = 'rejected';
    try {    
        $update_query = <<<'SQL'
            UPDATE department_users
            SET status = :new_status
            WHERE department_id = :department_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':department_id', $department_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_success = $stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Rejecting Department request account failed. Error: ' . $e->getMessage());
    }
}

