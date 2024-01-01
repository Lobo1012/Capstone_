<?php

declare(strict_types=1);

// Updates the Officials in the database.
function updateOfficials(
    object $pdo, 
    string $igp, 
    string $campus_director, 
    string $recommending_approval, 
    int $id
): bool {
    try {
        // Update the officials.
        $update_query = <<<'SQL'
            UPDATE officials
            SET igp = :igp, campus_director = :campus_director, recommending_approval = :recommending_approval
            WHERE official_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':igp', $igp, PDO::PARAM_STR);
        $stmt->bindParam(':campus_director', $campus_director, PDO::PARAM_STR);
        $stmt->bindParam(':recommending_approval', $recommending_approval, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Update officials failed. Error: ' . $e->getMessage());
    }
}

// Function to return an associative array with official ID as key.
function fetchOfficialsData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM officials;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $official_data = [];

        while ($official = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $official_data[$official['official_id']] = $official;
        }

        return $official_data;
    } catch (Exception $e) {
        throw new Exception('Fetch officials data failed. Error: ' . $e->getMessage());
    }
}