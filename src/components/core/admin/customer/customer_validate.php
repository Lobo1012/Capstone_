<?php

declare(strict_types=1);

// Validator for edit customer
function editCustomerValidator(
    object $pdo, 
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $address,
    int $customer_id
): string {
    if ($error = validateInputs($firstname, $lastname, $email, $phone, $address)) {
        return $error;
    } elseif ($error = validateFullname($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $customer_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $customer_id)) {
        return $error;
    } elseif ($error = validateAddress($address)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $firstname, $lastname, $email, $phone, $address, $customer_id)) {
        return $error;
    }
    return '';
}
    
// Validates the customer input fields.
function validateInputs(string $firstname, string $lastname, string $email, string $phone, string $address): string {
    if (empty($firstname) || empty($lastname) || empty($email) || empty($phone) || empty($address)) {
        return 'All fields are required.';
    }
    return '';
}

// Validates the customer full name input fields.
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
    
// Validates the customer email.
function validateEmail(object $pdo, string $email, int $customer_id): string {
    try {
        $get_query = 'SELECT * FROM customers WHERE email = :email AND customer_id != :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Customer ID "' . $customer_id . '" email update failed: already in use.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer email failed. Error: ' . $e->getMessage());
    }
}

// Validates the customer phone number.
function validatePhone(object $pdo, string $phone, int $customer_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM customers WHERE phone = :phone AND customer_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Customer ID "' . $customer_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate customer phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the customer address.
function validateRegisterAddress(string $address): string {
    if (strlen($address) < 2) {
        return 'Address is too short.';
    } elseif (strlen($address) > 100) {
        return 'Address is too long.';
    } elseif (!preg_match('/^[a-zA-Z0-9\s\,\-]+$/', $address)) {
        return 'Address is invalid.';
    }
    return '';
}

// Checks if the data of an customer with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $firstname, string $lastname, string $email, string $phone, string $address, int $customer_id): string {
    try {
        $get_query = 'SELECT * FROM customers WHERE customer_id = :id';
        
        $current_customer_data = $pdo->prepare($get_query);
        $current_customer_data->bindParam(':id', $customer_id, PDO::PARAM_INT );
        $current_customer_data->execute();
        $current_customer = $current_customer_data->fetch();

        if ($current_customer['first_name'] === $firstname &&
            $current_customer['last_name'] === $lastname &&
            $current_customer['email'] === $email &&
            $current_customer['phone'] === $phone &&
            $current_customer['address'] === $address
        ) {
            return 'No changes were made to Custmer ID number "' . $customer_id . '".';
        } else {
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Check customer data failed. Error: ' . $e->getMessage());
    }
}