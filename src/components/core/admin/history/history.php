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

        date_default_timezone_set('Asia/Manila');
        $date_time = new DateTime();
        $created_at = $date_time->format('Y-m-d H:i:s');

        $insert_query = <<<'SQL'
            INSERT INTO history (role, message, created_at)
            VALUES (:role, :message, :created_at);
        SQL;
        
        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':created_at', $created_at);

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