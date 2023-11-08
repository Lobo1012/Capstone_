<?php

declare(strict_types=1);

// Validate approval token
function approvalTokenValidate(object $pdo, string $approve_token): string {
    if (empty($approve_token)) {
        return 'Approved token is required.';
    }
    
    $get_query = 'SELECT * FROM customer_requests WHERE approve_token = :approve_token';

    $stmt = $pdo->prepare($get_query);
    $stmt->bindParam(':approve_token', $approve_token);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        return 'Approved token is not valid.';
    }
    return '';
}