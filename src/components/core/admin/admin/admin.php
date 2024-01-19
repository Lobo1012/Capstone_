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
function updateAdmin(
    object $pdo, 
    string $first_name,
    string $middle_initial,
    string $last_name, 
    string $username, 
    string $email, 
    string $phone, 
    int $admin_id
): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE admin
            SET first_name = :first_name, 
                middle_initial = :middle_initial, 
                last_name = :last_name, 
                username = :username, 
                email = :email, 
                phone = :phone
            WHERE admin_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindParam(':middle_initial', $middle_initial, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $last_name, PDO::PARAM_STR);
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