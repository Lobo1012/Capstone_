<?php

declare(strict_types=1);

/**
 * Edit Approver validator.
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
function editApproverValidator(object $pdo, int $id,  string $firstname, string $lastname, string $email, string $phone): string {
    if ($input_error = validateApproverInputs($firstname, $lastname, $email, $phone)) {
        return $input_error;
    } elseif ($email_error = validateApproverEmail($pdo, $id, $email)) {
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
function validateApproverInputs(string $firstname, string $lastname, string $email, string $phone): string {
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
function validateApproverEmail(object $pdo, int $id, string $email): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM approvers WHERE email = :email AND approver_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'The email address of Approver Id number '.$id.' could not be updated because it is already in use by another account.';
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
            $fetch_query = 'SELECT * FROM approvers WHERE phone = :phone AND approver_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'The phone number of Approver Id number '.$id.' could not be updated because it is already in use by another account.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone validation query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Check if data for an approver has changed in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param int $id The ID of the approver.
 * @param string $firstname The updated first name.
 * @param string $lastname The updated last name.
 * @param string $email The updated email.
 * @param string $phone The updated phone number.
 *
 * @return string A message indicating whether data has changed or not.
 * @throws Exception if there's an error in the query execution.
 */
function checkIfDataChanged(object $pdo, int $id, string $firstname, string $lastname, string $email, string $phone): string {
    try {
        // Get the current Approver data.
        $currentApproverData = $pdo->prepare('SELECT * FROM approvers WHERE approver_id = ?');
        $currentApproverData->execute([$id]);
        $currentApprover = $currentApproverData->fetch();

        // Compare the current Approver data to the updated data.
        if ($currentApprover['first_name'] === $firstname &&
            $currentApprover['last_name'] === $lastname &&
            $currentApprover['email'] === $email &&
            $currentApprover['phone'] === $phone) {
            return 'No changes were made to the data for Approver Id number '.$id.'.';
        } else {
            return '';
        }
    } catch (Exception $e) {
        throw new Exception('Apprpvers data check failed. Error: ' . $e->getMessage());
    }
}