<?php

declare(strict_types=1);

/**
 * Edit Department validator.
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
function editDepartmentValidator(object $pdo, int $id,  string $firstname, string $lastname, string $email, string $phone): string {
    if ($input_error = validateDepartmentInputs($firstname, $lastname, $email, $phone)) {
        return $input_error;
    } elseif ($email_error = validateDepartmentEmail($pdo, $id, $email)) {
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
function validateDepartmentInputs(string $firstname, string $lastname, string $email, string $phone): string {
    if (empty($firstname) || empty($lastname) || empty($email) || empty($phone)) {
        return 'All fields are required.';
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
function validateDepartmentEmail(object $pdo, int $id, string $email): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM department_users WHERE email = :email AND department_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The email address of Department Id number '.$id.' could not be updated because it is already in use by another account.';
        }
            return '';
        } catch (Exception $e) {
            throw new Exception('Email validate query failed. Error: ' . $e->getMessage());
        }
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
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM department_users WHERE phone = :phone AND department_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'The phone number of Department Id number '.$id.' could not be updated because it is already in use by another account.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone validation query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Check if data for a department has changed.
 *
 * @param object $pdo PDO object for database connection
 * @param int $id Department ID
 * @param string $firstname New first name
 * @param string $lastname New last name
 * @param string $email New email
 * @param string $phone New phone number
 *
 * @return string Message indicating changes or no changes
 */
function checkIfDataChanged(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone): string {
    // Get the current Department data.
    $currentDepartmentData = $pdo->prepare('SELECT * FROM department_users WHERE department_id = ?');
    $currentDepartmentData->execute([$id]);
    $currentDepartment = $currentDepartmentData->fetch();

    // Compare the current Department data to the updated data.
    if ($currentDepartment['first_name'] === $firstname &&
        $currentDepartment['last_name'] === $lastname &&
        $currentDepartment['email'] === $email &&
        $currentDepartment['phone'] === $phone) {

        // No changes were made to the data.
        return 'No changes were made to the data for Department Id number '.$id.'.';
    } else {
        // Data has changed.
        return '';
    }
}