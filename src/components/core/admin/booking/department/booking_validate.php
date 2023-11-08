<?php

declare(strict_types=1);

// Validate approval token
function approvalTokenValidate(object $pdo, string $approve_token): string {
    try {
        $get_query = 'SELECT * FROM department_requests WHERE approve_token = :token;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':token', $approve_token);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return 'Approve token is not valid.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate departmetn approval token failed. Error: ' . $e->getMessage());
    }
}

// Equipment validate.
function equipmentValidate($serializedEquipments): string {
    $equipments = $serializedEquipments;

    if (empty($equipments)) {
        return 'Equipment is empty.';
    }
    return '';
}