<?php

declare(strict_types=1);

// Fetch history data.
function getHistory(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM history;';

        $stmt = $pdo->prepare($get_query);
        
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch history data failed. Error: ' . $e->getMessage());
    }
}

// Create new History.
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
        throw new Exception('New history failed. Error: ' . $e->getMessage());
    }
}