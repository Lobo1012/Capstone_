<?php

declare(strict_types=1);

// Retrieves a list of admin data from the database.
function getAdmins(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM admin;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch admin data failed. Error: ' . $e->getMessage());
    }
}

// Fetch admin row from the database.
function getAdminRow(object $pdo, int $admin_id): string {
    try {
        $get_query = 'SELECT * FROM admin WHERE admin_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $admin_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch admin row data failed. Error: ' . $e->getMessage());
    }
}

// Update admin data from the database.
function updateAdmin(object $pdo, string $username, string $email, string $phone, int $admin_id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE admin
            SET username = :username, email = :email, phone = :phone
            WHERE admin_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $admin_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update admin account failed. Error: ' . $e->getMessage());
    }
}

// Delete admin data from the database.
function deleteAdmin(object $pdo, int $admin_id): bool {    
    try {
        $delete_query = 'DELETE FROM admin WHERE admin_id = :id;';
        
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $admin_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete admin account failed. Error: ' . $e->getMessage());
    }
}

// Displays an HTML table of admin information.
function displayAdminsTable(object $pdo): void {
    foreach (getAdmins($pdo) as $admin) {
        echo '<tr>';
            echo '<td><p class="small">' . htmlspecialchars(strval($admin['admin_id'])) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($admin['username']) . '</p></td>';
            echo '<td><p class="small">' . htmlspecialchars($admin['email']) . '</p></td>';

            if ($admin['photo'] !== 'N/A') {
                echo '<td><img src="../../src/uploads/admin/' . htmlspecialchars(strval($admin['admin_id'])) . '/' . htmlspecialchars($admin['photo']) . '" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Admin"></td>';
            } else {
                echo '<td><img src="../assets/image/evsu-2.png" class="manage-account-img shadow" style="cursor:pointer" height="30" width="30" alt="Admin"></td>';
            }
            
            if ($admin['status'] === 'active') {
                echo '<td><p class="small"><span class="badge badge-success">' . htmlspecialchars(ucfirst($admin['status'])) . '</span></p></td>';
            } elseif ($admin['status'] === 'inactive') {
                echo '<td><p class="small"><span class="badge badge-danger">' . htmlspecialchars(ucfirst($admin['status'])) . '</span></p></td>';
            }
            
            echo '<td>
                <button class="btn btn-secondary btn-sm" id="admin-details-btn" data-id="' . $admin['admin_id'] . '" title="Details"><i class="bi bi-search"></i></button>
                <button class="btn btn-primary btn-sm" id="admin-edit-btn" data-id="' . $admin['admin_id'] .'" title="Edit"><i class="bi bi-pen-fill"></i></button>
                <button class="btn btn-danger btn-sm" id="admin-delete-btn" data-id="' . $admin['admin_id'] . '" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </td>';
        echo '</tr>';
    }
}