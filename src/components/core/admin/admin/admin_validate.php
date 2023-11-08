<?php

declare(strict_types=1);

// Validator for edit admin
function editAdminValidator(object $pdo, string $username, string $email, string $phone, int $admin_id): string {
    if ($error = validateInputs($username, $email, $phone)) {
        return $error;
    } elseif ($error = validateUsername($pdo, $username, $admin_id)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $admin_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $admin_id)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $username, $email, $phone, $admin_id)) {
        return $error;
    }
    return '';
}
    
// Validates the admin input fields.
function validateInputs(string $username, string $email, string $phone): string {
    if (empty($username) || empty($email) || empty($phone)) {
        return 'All fields are required.';
    }
    return '';
}

// Validates the username input fields.
function validateUsername(object $pdo, string $username, int $admin_id): string {
    if (strlen($username) < 4) {
        return 'Username is too short.';
    } elseif (strlen($username) > 100) {
        return 'Username is too long.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = :username AND admin_id != :id;');
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':id', $admin_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Admin ID "' . $admin_id . '" username update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate admin username failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the admin email.
function validateEmail(object $pdo, string $email, int $admin_id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $get_query = 'SELECT * FROM admin WHERE email = :email AND admin_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $admin_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Admin ID "' . $admin_id . '" email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate admin email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the admin phone number.
function validatePhone(object $pdo, string $phone, int $admin_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM admin WHERE phone = :phone AND admin_id != :admin_id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':admin_id', $admin_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Admin ID "' . $admin_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate admin phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Checks if the data of an admin with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $username, string $email, string $phone, int $admin_id): string {
    try {
        $get_query = 'SELECT * FROM admin WHERE admin_id = :id';
        $current_admin_data = $pdo->prepare($get_query);
        $current_admin_data->bindParam(':id', $admin_id, PDO::PARAM_INT );
        $current_admin_data->execute();
        $current_admin = $current_admin_data->fetch();

        if (
            $current_admin['username'] === $username &&
            $current_admin['email'] === $email &&
            $current_admin['phone'] === $phone
        ) {
            return 'No changes were made to Admin ID number "' . $admin_id . '".';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check admin data failed. Error: ' . $e->getMessage());
    }
}

// Checks if the specified admin account is the master admin.
function isMasterAdmin(object $pdo, int $admin_id): bool {
    try {
        $get_query = 'SELECT * FROM admin;';
        $stmt = $pdo->prepare($get_query);
        $stmt->execute();
        $admin = $stmt->fetch();

        if ($admin_id === 1 && $admin['admin_id'] === 1) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        throw new Exception('Get master admin failed. Error: ' . $e->getMessage());
    }
}