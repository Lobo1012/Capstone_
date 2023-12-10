<?php

declare(strict_types=1);

// Retrieves a list of cashier data from the database.
function getCashiers(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM cashiers;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch cashier data failed. Error: ' . $e->getMessage());
    }
}

// Fetch cashier row from the database.
function getCashierRow(object $pdo, int $cashier_id): string {
    try {
        $get_query = 'SELECT * FROM cashiers WHERE cashier_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $cashier_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Fetch cashier row data failed. Error: ' . $e->getMessage());
    }
}

// Update cashier data from the database.
function updateCashier(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $cashier_id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE cashiers
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone
            WHERE cashier_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':first_name', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $cashier_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update cashier account failed. Error: ' . $e->getMessage());
    }
}

// Delete cashier data from the database.
function deleteCashier(object $pdo, int $cashier_id): bool {
    try {
        $delete_query = 'DELETE FROM cashiers WHERE cashier_id = :id;';
        
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $cashier_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete cashier account failed. Error: ' . $e->getMessage());
    }
}