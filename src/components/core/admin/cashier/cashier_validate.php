<?php

declare(strict_types=1);

// Validator for edit cashier
function editCashierValidator(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $cashier_id): string {
    if ($error = validateFullname($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $cashier_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $cashier_id)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $firstname, $lastname, $email, $phone, $cashier_id)) {
        return $error;
    }
    return '';
}

// Validates the cashier full name input fields.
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
    
// Validates the cashier email.
function validateEmail(object $pdo, string $email, int $cashier_id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $get_query = 'SELECT * FROM cashiers WHERE email = :email AND cashier_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $cashier_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Cashier ID "' . $cashier_id . '" email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate cashier email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the cashier phone number.
function validatePhone(object $pdo, string $phone, int $cashier_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must have a country code or 12 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM cashiers WHERE phone = :phone AND cashier_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $cashier_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Cashier ID "' . $cashier_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate cashier phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Checks if the data of an cashier with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $firstname, string $lastname, string $email, string $phone, int $cashier_id): string {
    try {
        $get_query = 'SELECT * FROM cashiers WHERE cashier_id = :id';
        $current_cashier_data = $pdo->prepare($get_query);
        $current_cashier_data->bindParam(':id', $cashier_id, PDO::PARAM_INT );
        $current_cashier_data->execute();
        $current_cashier = $current_cashier_data->fetch();

        if ($current_cashier['first_name'] === $firstname &&
            $current_cashier['last_name'] === $lastname &&
            $current_cashier['email'] === $email &&
            $current_cashier['phone'] === $phone
        ) {
            return 'No changes made to cashier ID ' . $cashier_id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check cashier data failed. Error: ' . $e->getMessage());
    }
}