<?php

declare(strict_types=1);

// Validator for edit terms and conditions.
function editTermsAndConditionsValidator(
    object $pdo, 
    string $term_1, 
    string $term_2, 
    string $term_3, 
    string $term_4, 
    string $term_5, 
    string $term_6
): string {
    if ($error = validateNoChanges($pdo, $term_1, $term_2, $term_3, $term_4, $term_5, $term_6)) {
        return $error;
    } elseif ($error = validateTerms($term_1, $term_2, $term_3, $term_4, $term_5, $term_6)) {
        return $error;
    }
    return '';
}

// Validates the terms and conditions input fields.
function validateTerms(
    string $term_1, 
    string $term_2, 
    string $term_3, 
    string $term_4, 
    string $term_5, 
    string $term_6
): string {
    $terms = [$term_1, $term_2, $term_3, $term_4, $term_5, $term_6];

    foreach ($terms as $index => $term) {

        $index = $index + 1;

        if (strip_tags($term) !== $term) {
            return "Term $index cannot contain HTML or script tags.";
        }
    }

    return '';
}

// Validate terms and conditions input changes.
function validateNoChanges(
    object $pdo, 
    string $term_1, 
    string $term_2, 
    string $term_3, 
    string $term_4, 
    string $term_5, 
    string $term_6
): string {
    try {
        $id = 1;

        $get_query = 'SELECT * FROM terms_and_conditions WHERE id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $result = $stmt->fetch();

        if (
            $result['term_1'] === $term_1 &&
            $result['term_2'] === $term_2 &&
            $result['term_3'] === $term_3 &&
            $result['term_4'] === $term_4 &&
            $result['term_5'] === $term_5 &&
            $result['term_6'] === $term_6
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate terms and conditions data changes failed. Error: ' . $e->getMessage());
    }
}