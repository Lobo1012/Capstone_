<?php

declare(strict_types=1);

// Validator for edit office
function editOfficeValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $office_name,
    int $office_id
): string {
    if ($error = validateFullname($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $office_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $office_id)) {
        return $error;
    } elseif ($error = validateOfficeName($office_name)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $firstname, $lastname, $email, $phone, $office_name, $office_id)) {
        return $error;
    }
    return '';
}

// Validates the office user full name input fields.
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
    
// Validates the admin email.
function validateEmail(object $pdo, string $email, int $office_id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $get_query = 'SELECT * FROM office_users WHERE email = :email AND office_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $office_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Office User ID "' . $office_id . '" email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate office email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the admin phone number.
function validatePhone(object $pdo, string $phone, int $office_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must have a country code or 12 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM office_users WHERE phone = :phone AND office_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $office_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Office User ID "' . $office_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate office phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the office's office name
function validateOfficeName(string $office_name): string {
    if (strlen($office_name) < 2) {
        return 'Office name is too short.';
    } elseif (strlen($office_name) > 100) {
        return 'Office name is too long.';
    }
    return '';
}

// Checks if the data of an office user with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $firstname, string $lastname, string $email, string $phone, string $office_name, int $office_id): string {
    try {
        $get_query = 'SELECT * FROM office_users WHERE office_id = :id';
        
        $current_office_data = $pdo->prepare($get_query);
        $current_office_data->bindParam(':id', $office_id, PDO::PARAM_INT );
        $current_office_data->execute();
        $current_office = $current_office_data->fetch();

        if ($current_office['first_name'] === $firstname &&
            $current_office['last_name'] === $lastname &&
            $current_office['email'] === $email &&
            $current_office['phone'] === $phone &&
            $current_office['office_name'] === $office_name
        ) {
            return 'No changes made to office ID ' . $office_id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check office user data failed. Error: ' . $e->getMessage());
    }
}