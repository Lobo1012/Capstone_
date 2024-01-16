<?php

declare(strict_types=1);

// Function to handle updating terms and conditions
function updateTermsAndConditions(
    object $pdo,
    string $term_1,
    string $term_2,
    string $term_3,
    string $term_4,
    string $term_5,
    string $term_6
): bool {
    try {
        $id = 1;

        $update_query = <<<'SQL'
            UPDATE terms_and_conditions
            SET term_1 = :term_1, term_2 = :term_2, term_3 = :term_3, term_4 = :term_4, term_5 = :term_5, term_6 = :term_6
            WHERE id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':term_1', $term_1, PDO::PARAM_STR);
        $stmt->bindParam(':term_2', $term_2, PDO::PARAM_STR);
        $stmt->bindParam(':term_3', $term_3, PDO::PARAM_STR);
        $stmt->bindParam(':term_4', $term_4, PDO::PARAM_STR);
        $stmt->bindParam(':term_5', $term_5, PDO::PARAM_STR);
        $stmt->bindParam(':term_6', $term_6, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return true;
    } catch (Exception $e) {
        throw new Exception('Updating terms and conditions data failed. Error: ' . $e->getMessage());
    } 
}

// Fetch terms and conditions data.
function fetchTermsAndConditionsData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM terms_and_conditions;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        $terms_data = [];

        while ($terms = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $terms_data[$terms['id']] = $terms;
        }

        return $terms_data;
    } catch (Exception $e) {
        throw new Exception('Fetch terms and conditons data failed. Error: ' . $e->getMessage());
    }
}

// Fetch terms row from the database.
function getTermsRow(object $pdo, int $id): string {
    try {
        $get_query = 'SELECT * FROM terms_and_conditions WHERE id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return json_encode($row);
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('get terms query failed. Error: ' . $e->getMessage());
    }
}