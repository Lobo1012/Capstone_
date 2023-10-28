<?php

declare(strict_types=1);

/**
 * Edit admin validator.
 * 
 * @param object $pdo The database connection.
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * @param int $id The hidden Id of the form.
 * 
 * @return string An error message if there is an an error, else return an empty string.
 */
function editAdminValidator(object $pdo, string $username, string $email, string $phone, int $id): string {
    if ($error = validateAdminInputs($username, $email, $phone)) {
        return $error;
    } elseif ($error = validateAdminEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateAdminPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $username, $email, $phone, $id)) {
        return $error;
    }
    return '';
}
    
/**
 * Validate input fields.
 * 
 * @param string $username The username input.
 * @param string $email The email input.
 * @param string $phone The phone input.
 * 
 * @return string An error message if there is an empty inputs, else return an empty string.
 */
function validateAdminInputs(string $username, string $email, string $phone): string {
    if (empty($username) || empty($email) || empty($phone)) {
        return 'All fields are required.';
    }
    return '';
}

/**
 * Validate email.
 *
 * @param object $pdo The database connection.
 * @param string $email The email input.
 * @param int $id The hidden Id of the form.
 * 
 * @return string An error message if the email is already registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateAdminEmail(object $pdo, string $email, int $id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE email = :email AND admin_id != :admin_id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':admin_id', $id, PDO::PARAM_INT);
            $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return 'Admin ID ' . $id . ' email update failed: already in use.';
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
 * @param int $id The hidden Id of the form.
 * 
 * @return string An error message if the phone number is already registered, else return an empty string.
 * @throws Exception If there was an error querying the database.
 */
function validateAdminPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE phone = :phone AND admin_id != :admin_id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':admin_id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Admin ID ' . $id . ' phone update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Phone validation query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Check if data for an admin has changed in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param int $id The ID of the approver.
 * @param string $username The updated username.
 * @param string $email The updated email.
 * @param string $phone The updated phone number.
 *
 * @return string A message indicating whether data has changed or not.
 * @throws Exception if there's an error in the query execution.
 */
function checkIfDataChanged(object $pdo, string $username, string $email, string $phone, int $id): string {
    try {
        // Get the current Admin data.
        $current_admin_data = $pdo->prepare('SELECT * FROM admin WHERE admin_id = ?');
        $current_admin_data->execute([$id]);
        $current_admin = $current_admin_data->fetch();

        // Compare the current Admin data to the updated data.
        if (
            $current_admin['username'] === $username &&
            $current_admin['email'] === $email &&
            $current_admin['phone'] === $phone
        ) {
            return 'No changes were made to Admin ID number ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Admin data check failed. Error: ' . $e->getMessage());
    }
}

/**
 * Checks if the specified admin account is the master admin.
 *
 * @param object $pdo A PDO object that represents a connection to the database.
 * @param int $admin_id The ID of the admin account to check.
 *
 * @return bool True if the admin account is the master admin, false otherwise.
 *
 * @throws Exception If an error occurs while querying the database.
 */
function isMasterAdmin(object $pdo, int $admin_id): bool {
    try {
        $fetch_query = 'SELECT * FROM admin;';

        $stmt = $pdo->prepare($fetch_query);
        $stmt->execute();
        $admin = $stmt->fetch();

        if ($admin_id === 1 && $admin['admin_id'] === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Get master admin query failed. Error: ' . $e->getMessage());
    }
}