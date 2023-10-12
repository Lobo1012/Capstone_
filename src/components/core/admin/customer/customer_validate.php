<?php

declare(strict_types=1);

/**
 * Edit customer validator.
 * 
 * @param object $pdo The database connection.
 * @param int $id The hidden id of the form.
 * @param string $firstname The firstname input.
 * @param string $lastname The lastname input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * 
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function editCustomerValidator(object $pdo, int $id,  string $firstname, string $lastname, string $email, string $phone): string {
    if ($input_error = validateCustomerInputs($firstname, $lastname, $email, $phone)) {
        return $input_error;
    } elseif ($email_error = validateCustomerEmail($pdo, $email, $id)) {
        return $email_error;
    } elseif ($phone_error = validatePhone($pdo, $phone, $id)) {
        return $phone_error;
    }
    return '';
}
    
/**
 * Validate input fields.
 * 
 * @param string $firstname The firstname input.
 * @param string $lastname The lastname input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * 
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateCustomerInputs(string $firstname, string $lastname, string $email, string $phone): string {
    if (empty($firstname) || empty($lastname) || empty($email) || empty($phone)) {
        return 'Fill all input fields!';
    }
    return '';
}
    
/**
 * Validate the email if it is already registered in the database.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * 
 * @return string An error message if the email is already registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateCustomerEmail(object $pdo, string $email): string {
    try {
        $fetch_query = 'SELECT * FROM customers WHERE email = :email AND id != :id;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Email already being used!.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Email Validate Query Failed. Error: ' . $e->getMessage());
    }
}

/**
 * Validate phone number.
 *
 * @param object $pdo The database connection.
 * @param string $phone The phone input.
 * @param int $id The id.
 * 
 * @return string An error message if the email is already registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validatePhone( object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits!';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits!';
    } else {
        try {
            $fetch_query = 'SELECT * FROM customers WHERE phone = :phone AND id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Phone number is already being used!';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone Validation Query Failed. Error: ' . $e->getMessage());
        }
    }
}