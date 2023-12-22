<?php

declare(strict_types=1);

// Fetch history.
function getHistory(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM history ORDER BY history_id DESC;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch history data failed. Error: ' . $e->getMessage());
    }
}

// Create history.
function insertHistory(object $pdo, string $role, string $message): bool {
    try {
        $insert_query = <<<'SQL'
            INSERT INTO history (role, message)
            VALUES (:role, :message);
        SQL;
        
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':message', $message);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Create history failed. Error: ' . $e->getMessage());
    }
}

// Delete history.
function deleteHistory(object $pdo, int $history_id): bool {    
    try {
        $delete_query = 'DELETE FROM history WHERE history_id = :id;';
        
        $stmt = $pdo->prepare($delete_query);
        $stmt->bindParam(':id', $history_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete history failed. Error: ' . $e->getMessage());
    }
}