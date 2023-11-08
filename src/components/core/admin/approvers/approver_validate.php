<?php

declare(strict_types=1);

// Validator for edit approver
function editapproverValidator(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $approver_id): string {
    if ($error = validateInputs($firstname, $lastname, $email, $phone)) {
        return $error;
    } elseif ($error = validateFullname($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $approver_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $approver_id)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $firstname, $lastname, $email, $phone, $approver_id)) {
        return $error;
    }
    return '';
}
    
// Validates the approver input fields.
function validateInputs(string $firstname, string $lastname, string $email, string $phone): string {
    if (empty($firstname) || empty($lastname) || empty($email) || empty($phone)) {
        return 'All fields are required.';
    }
    return '';
}

// Validates the approver full name input fields.
function validateFullname(string $firstname,string $lastname): string {
    if (strlen($firstname) < 2) {
        return 'First name is too short.';
    } elseif (strlen($firstname) > 50) {
        return 'First name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $firstname)) {
        return 'Please enter a valid first name.';
    } elseif (strlen($lastname) < 2) {
        return 'Last name is too short.';
    } elseif (strlen($lastname) > 50) {
        return 'Last name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $lastname)) {
        return 'Please enter a valid last name.';
    }
    return '';
}
    
// Validates the approver email.
function validateEmail(object $pdo, string $email, int $approver_id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $get_query = 'SELECT * FROM approvers WHERE email = :email AND approver_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $approver_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Approver ID "' . $approver_id . '" email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate approver email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the approver phone number.
function validatePhone(object $pdo, string $phone, int $approver_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM approvers WHERE phone = :phone AND approver_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $approver_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Approver ID "' . $approver_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate approver phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Checks if the data of an approver with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $approver_id): string {
    try {
        $get_query = 'SELECT * FROM approvers WHERE approver_id = :id';
        $current_approver_data = $pdo->prepare($get_query);
        $current_approver_data->bindParam(':id', $approver_id, PDO::PARAM_INT );
        $current_approver_data->execute();
        $current_approver = $current_approver_data->fetch();

        if ($current_approver['first_name'] === $firstname &&
            $current_approver['last_name'] === $lastname &&
            $current_approver['email'] === $email &&
            $current_approver['phone'] === $phone
        ) {
            return 'No changes were made to Approver ID number "' . $approver_id . '".';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check approver data failed. Error: ' . $e->getMessage());
    }
}