<?php

declare(strict_types=1);

// Retrieves a list of office user data from the database.
function getOfficeUsers(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM office_users;';

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch office data failed. Error: ' . $e->getMessage());
    }
}

// Fetch office account that is pending and rejected.
function getOfficePendingRejected(object $pdo): array {
    try {
        $get_query = "SELECT * FROM office_users WHERE status = 'pending' OR status = 'rejected';";

        $stmt = $pdo->prepare($get_query);

        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch office data failed. Error: ' . $e->getMessage());
    }
}

// Fetch office user row from the database.
function getOfficeUserRow(object $pdo, int $office_id): string {
    try {
        $get_query = 'SELECT * FROM office_users WHERE office_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $office_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch office user row data failed. Error: ' . $e->getMessage());
    }
}

// Update office user data from the database.
function updateOfficeUser(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $office_name,
    int $office_id
): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE office_users
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, office_name = :office_name
            WHERE office_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':office_name', $office_name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $office_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update office user account failed. Error: ' . $e->getMessage());
    }
}

// Delete office user data from the database.
function deleteOfficeUser(object $pdo, int $office_id): bool {
    try {
        // Remove the Foreign Key Constraint Temporarily
        $remove_query = <<<'SQL'
            ALTER TABLE `office_requests`
            DROP FOREIGN KEY FK_officeRequests;
        SQL;

        $stmt = $pdo->prepare($remove_query);
        $stmt->execute();

        // Delete the Customer Row
        $delete_query = <<<'SQL'
            DELETE FROM office_users
            WHERE office_id = :id;
        SQL;

        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $office_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            // Recreate the Foreign Key Constraint
            $recreate_query = <<<'SQL'
                ALTER TABLE `office_requests`
                ADD CONSTRAINT FK_officeRequests
                FOREIGN KEY (`office_id`) REFERENCES `office_users`(`office_id`);
            SQL;
            
            $stmt = $pdo->prepare($recreate_query);
            $stmt->execute();
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete office user account failed. Error: ' . $e->getMessage());
    }
}

// Displays an HTML table of office user information.
function displayOfficeRequestAccountsTable(object $pdo): void {
    foreach (getOfficePendingRejected($pdo) as $office) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($office['office_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($office['first_name']) . ' ' . htmlspecialchars($office['last_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($office['email']) . '</p></td>';

            if ($office['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/office/' . htmlspecialchars(strval($office['office_id'])) . '/' . htmlspecialchars($office['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="office"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="manage-account-img shadow" id="venue-image" style="cursor:pointer" height="30" width="30" alt="office"></td>';
            }

            if ($office['status'] === 'pending') {
                echo '<td><p class="small"><span class="badge badge-warning">' . htmlspecialchars(ucfirst($office['status'])) . '</span></p></td>';
            } elseif ($office['status'] === 'rejected') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($office['status'])) . '</span></p></td>';
            }

            echo '<td>
                <button class="btn btn-secondary btn-sm office_details" data-id="' . $office['office_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button  class="btn btn-primary btn-sm approve officeApproveBtn" data-id="' . $office['office_id'] . '" title="Approve"><i class="bi bi-hand-thumbs-up-fill"></i></button>
                <button  class="btn btn-danger btn-sm approve officeDisapproveBtn" data-id="' . $office['office_id'] . '" title="Disapprove"><i class="bi bi-hand-thumbs-down-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteoffice_acc" data-id="' . $office['office_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}


// Get office full name.
function getOfficeName(object $pdo, int $office_id): string {
    try {
        $get_query = 'SELECT first_name, last_name FROM office_users WHERE office_id = :office_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':office_id', $office_id);

        if ($stmt->execute()) {
            $office = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($office) {
                return $office['first_name'] . ' ' . $office['last_name'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get office name failed. Error: ' . $e->getMessage());
    }
}

// Gets office email.
function getOfficeEmail(object $pdo, int $office_id): string {
    try {
        $get_query = 'SELECT email FROM office_users WHERE office_id = :office_id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':office_id', $office_id);

        if ($stmt->execute()) {
            $office = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($office) {
                return $office['email'];
            }
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Get office email failed. Error: ' . $e->getMessage());
    }
}

// Office account request approve
function approveOfficeAccountRequest(object $pdo, int $office_id): bool {
    $new_status = 'active';
    try {    
        $update_query = <<<'SQL'
            UPDATE office_users
            SET status = :new_status
            WHERE office_id = :office_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':office_id', $office_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_success = $stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Approving office request account failed. Error: ' . $e->getMessage());
    }
}

// Office account request reject
function rejectOfficeAccountRequest(object $pdo, int $office_id): bool {
    $new_status = 'rejected';
    try {    
        $update_query = <<<'SQL'
            UPDATE office_users
            SET status = :new_status
            WHERE office_id = :office_id;
        SQL;
    
        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':office_id', $office_id, PDO::PARAM_INT);
        $stmt->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $update_success = $stmt->execute();
    
        if ($update_success) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Rejecting office request account failed. Error: ' . $e->getMessage());
    }
}