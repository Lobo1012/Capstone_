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
    } elseif ($email_error = validateCustomerEmail($pdo, $id, $email)) {
        return $email_error;
    } elseif ($phone_error = validatePhone($pdo, $phone, $id)) {
        return $phone_error;
    } elseif ($dataChangedError = checkIfDataChanged($pdo, $id, $firstname, $lastname, $email, $phone)) {
        return $dataChangedError;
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
function validateCustomerEmail(object $pdo, int $id, string $email): string {
    try {
        $fetch_query = 'SELECT * FROM customers WHERE email = :email AND customer_id != :id;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The email address of Customer Id number '.$id.' could not be updated because it is already in use by another account.';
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
            $fetch_query = 'SELECT * FROM customers WHERE phone = :phone AND customer_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'The phone number of Customer Id number '.$id.' could not be updated because it is already in use by another account.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone Validation Query Failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Check if customer data has been changed by comparing it to the current database records.
 *
 * @param object $pdo A PDO database connection.
 * @param int $id The customer ID.
 * @param string $firstname The updated first name.
 * @param string $lastname The updated last name.
 * @param string $email The updated email.
 * @param string $phone The updated phone number.
 *
 * @return string Returns a message if the data was unchanged or an empty string if data has changed.
 */
function checkIfDataChanged(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone): string {
    // Get the current customer data.
    $currentCustomerData = $pdo->prepare('SELECT * FROM customers WHERE customer_id = ?');
    $currentCustomerData->execute([$id]);
    $currentCustomer = $currentCustomerData->fetch();

    // Compare the current customer data to the updated data.
    if ($currentCustomer['first_name'] === $firstname &&
        $currentCustomer['last_name'] === $lastname &&
        $currentCustomer['email'] === $email &&
        $currentCustomer['phone'] === $phone) {

        // No changes were made to the data.
        return 'No changes were made to the data for Customer Id number '.$id.'.';
    } else {
        // Data has changed.
        return '';
    }
}
