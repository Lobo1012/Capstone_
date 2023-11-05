<?php

declare(strict_types=1);

// Create a validation "Enter approved token is required";


// Validate approval token
function approvalTokenValidate(PDO $pdo, string $approve_token): string
{
    if (empty($approve_token)) {
        return 'Enter approved token is required';
    }
    
    // Prepare the SQL statement.
    $sql = 'SELECT * FROM customer_requests WHERE approve_token = :approve_token';

    // Bind the approval token to the SQL statement.
    $pdoStatement = $pdo->prepare($sql);
    $pdoStatement->bindParam(':approve_token', $approve_token);

    // Execute the SQL statement.
    $pdoStatement->execute();

    // Check if the approval token is valid.
    if ($pdoStatement->rowCount() === 0) {
        // The approval token is not valid.
        return 'Approve token is not valid.';
    }
    // The approval token is valid.
    return '';
}