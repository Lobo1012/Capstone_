<?php

declare(strict_types=1);

// Officials update validator.
function updateOfficialsValidator(
    object $pdo, 
    string $igp, 
    string $campus_director, 
    string $recommending_approval, 
    int $id): string {
    if ($error = validateNoChanges($pdo, $igp, $campus_director, $recommending_approval, $id)) {
        return $error;
    } elseif ($error = validateIGP($igp)) {
        return $error;
    } elseif ($error = validateCampusDirector($campus_director)) {
        return $error;
    } elseif ($error = validateRecommendingApproval($recommending_approval)) {
        return $error;
    }
    return '';
}

// Validates IGP.
function validateIGP(string $igp): string {
    if (strlen($igp) < 2) {
        return 'IGP is too short.';
    } elseif (strlen($igp) > 255) {
        return 'IGP is too long.';
    } else {
        return '';
    }
}

// Validates campus director.
function validateCampusDirector(string $campus_director): string {
    if (strlen($campus_director) < 2) {
        return 'Campus director is too short.';
    } elseif (strlen($campus_director) > 255) {
        return 'Campus director is too long.';
    } else {
        return '';
    }
}

// Validates recommending approval.
function validateRecommendingApproval($recommending_approval): string {
    if (strlen($recommending_approval) < 2) {
        return 'Recommending approval is too short.';
    } elseif (strlen($recommending_approval) > 255) {
        return 'Recommending approval is too long.';
    } else {
        return '';
    }
}


// Validate officials input changes.
function validateNoChanges(
    object $pdo, 
    string $igp, 
    string $campus_director, 
    string $recommending_approval, 
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM officials WHERE official_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $official_ = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $official_['igp'] === $igp &&
            $official_['campus_director'] === $campus_director &&
            $official_['recommending_approval'] === $recommending_approval
        ) {
            return 'No changes made to Officials';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate officials data changes failed. Error: ' . $e->getMessage());
    }
}