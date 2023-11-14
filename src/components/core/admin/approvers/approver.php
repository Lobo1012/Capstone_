<?php

declare(strict_types=1);

// Retrieves a list of approver data from the database.
function getApprovers(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM approvers;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch approver data failed. Error: ' . $e->getMessage());
    }
}

// Fetch approver row from the database.
function getApproverRow(object $pdo, int $approver_id): string {
    try {
        $get_query = 'SELECT * FROM approvers WHERE approver_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $approver_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch approver row data failed. Error: ' . $e->getMessage());
    }
}

// Update approver data from the database.
function updateApprover(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $approver_id): bool {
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
        $stmt->bindParam(':id', $approver_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update approver account failed. Error: ' . $e->getMessage());
    }
}

// Delete approver data from the database.
function deleteApprover(object $pdo, int $approver_id): bool {
    try {
        $delete_query = 'DELETE FROM approvers WHERE approver_id = :id;';
        
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $approver_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete approver account failed. Error: ' . $e->getMessage());
    }
}

// Displays an HTML table of approver information.
function displayApproversTable(object $pdo): void {
    foreach (getApprovers($pdo) as $approver) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($approver['approver_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($approver['first_name']) . ' ' . htmlspecialchars($approver['last_name']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($approver['email']) . '</p></td>';

            if ($approver['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/approver/' . htmlspecialchars(strval($approver['approver_id'])) . '/' . htmlspecialchars($approver['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Approver"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Approver"></td>';
            }

            if ($approver['status'] === 'active') {
                echo '<td><p class="small"><span class="badge badge-success">' . htmlspecialchars(ucfirst($approver['status'])) . '</span></p></td>';
            } elseif ($approver['status'] === 'inactive') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($approver['status'])) . '</span></p></td>';
            }
            
            echo '<td>
                <button class="btn btn-secondary btn-sm approver_details" data-id="' . $approver['approver_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button class="btn btn-primary btn-sm editApproverbtn" data-id="' . $approver['approver_id'] . '" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm deleteApprover_acc" data-id="' . $approver['approver_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}