<?php

declare(strict_types=1);

/**
 * Validates the admin profile information.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $username The admin's username.
 * @param string $email The admin's email address.
 * @param string $phone The admin's phone number.
 * @param array $photo An array containing the admin's photo.
 * @param int $id The admin's ID.
 *
 * @return string An error message if validation fails, or an empty string if validation passes.
 */
function adminProfileValidator(
    object $pdo,
    string $username,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    if ($error = validateUsername($username)) {
        return $error;
    } elseif ($error = validateAdminEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateAdminPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

/**
 * Validates the customer profile information.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $firstname The customer's first name.
 * @param string $lastname The customer's last name.
 * @param string $email The customer's email address.
 * @param string $phone The customer's phone number.
 * @param string $address The customer's address.
 * @param array $photo An array containing the customer's photo.
 * @param int $id The customer's ID.
 *
 * @return string An error message if validation fails, or an empty string if validation passes.
 */
function customerProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $address,
    array $photo,
    int $id
): string {
    if ($error = validateFullName($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateCustomerEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateCustomerPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validateAddress($address)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

/**
 * Validates the department profile information.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $firstname The department's first name.
 * @param string $lastname The department's last name.
 * @param string $email The department's email address.
 * @param string $phone The department's phone number.
 * @param string $department The department's name.
 * @param array $photo An array containing the department's photo.
 * @param int $id The department's ID.
 *
 * @return string An error message if validation fails, or an empty string if validation passes.
 */
function departmentProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $department,
    array $photo,
    int $id
): string {
    if ($error = validateFullName($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateDepartmentEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateDepartmentPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validateDepartmentName($department)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

/**
 * Validates the approver profile information.
 *
 * @param PDO $pdo The PDO connection object.
 * @param string $firstname The approver's first name.
 * @param string $lastname The approver's last name.
 * @param string $email The approver's email address.
 * @param string $phone The approver's phone number.
 * @param array $photo An array containing the approver's photo.
 * @param int $id The approver's ID.
 *
 * @return string An error message if validation fails, or an empty string if validation passes.
 */
function approverProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    if ($error = validateFullName($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateApproverEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateApproverPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

/**
 * Validates a username.
 *
 * @param string $username The username.
 * @return string An error message if the username is invalid, or an empty string if the username is valid.
 */
function validateUsername(string $username): string {
    if (strlen($username) < 2) {
        return 'Username is too short.';
    } elseif (strlen($username) > 50) {
        return 'Username is too long.';
    }
    return '';
}

/**
 * Validate the full name input.
 * 
 * @param string $firstname The first name input.
 * @param string $lastname The last name input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateFullName(string $firstname,string $lastname): string {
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

/**
 * Validate the Admin email address input.
 * 
 * @param string $email The email input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateAdminEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE email = :email AND admin_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Admin email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the Customer email address input.
 * 
 * @param string $email The email input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateCustomerEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM customers WHERE email = :email AND customer_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Customer email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the Department email address input.
 * 
 * @param string $email The email input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateDepartmentEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM department_users WHERE email = :email AND department_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Department email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the Approver email address input.
 * 
 * @param string $email The email input.
 *
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateApproverEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM approvers WHERE email = :email AND approver_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Approver email validate query failed. Error: ' . $e->getMessage());
        }
    }
}

/**
 * Validate the Admin phone input.
 *
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateAdminPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE phone = :phone AND admin_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed phone already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Admin phone validate query failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

/**
 * Validate the Customer phone input.
 *
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateCustomerPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM customers WHERE phone = :phone AND customer_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed phone already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Customer phone validate query failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

/**
 * Validate the Department phone input.
 *
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateDepartmentPhone(object $pdo, string $phone, int $id): string {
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
                return 'Update failed phone is already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Department phone validate query failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

/**
 * Validate the Approver phone input.
 *
 * @param string $phone The phone input.
 * 
 * @return string An error message if the input is invalid, else return empty string.
 */
function validateApproverPhone(object $pdo, string $phone, int $id): string {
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
                return 'Update failed phone is already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Approver phone validate query failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

/**
 * Validate the address input.
 *
 * @param string $address The address input.
 * 
 * @return string An error message if the adresss is invalid, else return empty string.
 */
function validateAddress(string $address): string {
    if (!preg_match('/^[a-zA-Z0-9\s\,\-]+$/', $address)) {
        return 'Address is invalid.';
    }
    return '';
}

/**
 * Validate the address input.
 *
 * @param string $address The address input.
 * 
 * @return string An error message if the adresss is invalid, else return empty string.
 */
function validateDepartmentName(string $department): string {    
    if (strlen($department) < 2) {
        return 'Department is too short.';
    } elseif (strlen($department) > 250) {
        return 'Department is too long.';
    }
    return '';
}

/**
 * Validates a photo.
 *
 * @param array $photo The photo data.
 * @return string An error message if the photo is invalid, or an empty string if the photo is valid.
 */
function validatePhoto(array $photo): string {
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF', 'JPG'];
    $maxSize = 1 * 1024 * 1024; // 1MB

    $imageType = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));

    if (empty($photo['tmp_name'])) {
        return '';
    } elseif (!in_array($imageType, $allowedTypes)) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($photo['size'] > $maxSize) {
        return 'Image is too large. Maximum 1MB.';
    }
    return '';
}