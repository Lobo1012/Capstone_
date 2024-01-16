<?php

declare(strict_types=1);

// Validator for crate terms and conditions.
function createTermsValidator(string $title, string $description): string {
   if ($error = validateTerms($title, $description)) {
        return $error;
    } elseif ($error = limitCharacters($description)) {
        return $error;
    }
    return '';
}

// Validator for edit terms and conditions.
function editTermsValidator(object $pdo, string $title, string $description, int $id): string {
    if ($error = validateNoChanges($pdo, $title, $description, $id)) {
        return $error;
    } elseif ($error = validateTerms($title, $description)) {
        return $error;
    } elseif ($error = limitCharacters($description)) {
        return $error;
    }
    return '';
}

// Validates the terms and conditions input fields.
function validateTerms(string $title, string $description): string {
    $terms = [$title, $description];

    foreach ($terms as $index => $term) {

        $index = $index + 1;

        if (strip_tags($term) !== $term) {
            return "Term $index cannot contain HTML or script tags.";
        }
    }

    return '';
}

// Limit the description 1000 characters.
function limitCharacters(string $description): string {
    if (strlen($description) > 1000) {
        return 'Description should not exceed 1000 characters.';
    }
    return '';
}

// Validate terms and conditions input changes.
function validateNoChanges(object $pdo, string $title, string $description, int $id): string {
    try {
        $get_query = 'SELECT * FROM terms_and_conditions WHERE id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();

        // Trim both input and fetched data before comparison
        $title = trim($title);
        $description = trim($description);
        $resultTitle = trim($result['title']);
        $resultDescription = trim($result['description']);

        if ($resultTitle === $title && $resultDescription === $description) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate terms and conditions data changes failed. Error: ' . $e->getMessage());
    }
}