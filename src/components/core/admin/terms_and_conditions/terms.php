<?php

declare(strict_types=1);

// Create customer terms and conditions
function createCustomerTerms(object $pdo, string $title, string $description): bool {
    try {
        $insert_query = <<<'SQL'
            INSERT INTO terms_and_conditions (title, description)
            VALUES (:title, :description);
        SQL;

        $stmt = $pdo->prepare($insert_query);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->execute();

        return true;
    } catch (Exception $e) {
        throw new Exception('Create customer terms and conditions failed. Error: ' . $e->getMessage());
    } 
}

// Update customer terms and conditions
function updateCustomerTerms(object $pdo, string $title, string $description, int $id): bool {
    try {
        $update_query = <<<'SQL'
            UPDATE terms_and_conditions
            SET title = :title, description = :description
            WHERE id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return true;
    } catch (Exception $e) {
        throw new Exception('Updating customer terms and conditions failed. Error: ' . $e->getMessage());
    } 
}

// Delete customer terms and conditions
function deleteCustomerTerms(object $pdo, int $id): bool {
    try {
        $get_query = 'DELETE FROM terms_and_conditions WHERE id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Delete terms and conditions failed. Error: ' . $e->getMessage());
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

// Fetch all terms from the database.
function getAllTerms(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM terms_and_conditions;';
        
        $stmt = $pdo->query($get_query);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $rows;
    } catch (Exception $e) {
        throw new Exception('Failed to fetch terms. Error: ' . $e->getMessage());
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