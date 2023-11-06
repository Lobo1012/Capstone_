<?php

declare(strict_types=1);

// Validator for edit admin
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
    
// Validates the admin input fields.
function validateAdminInputs(string $username, string $email, string $phone): string {
    if (empty($username) || empty($email) || empty($phone)) {
        return 'All fields are required.';
    }
    return '';
}

// Validates the admin email.
function validateAdminEmail(object $pdo, string $email, int $id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM admin WHERE email = :email AND admin_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Admin ID ' . $id . ' email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate admin email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the admin phone number.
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
            throw new Exception('Validate admin phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Checks if the data of an admin with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $username, string $email, string $phone, int $id): string {
    try {
        $current_admin_data = $pdo->prepare('SELECT * FROM admin WHERE admin_id = :id');
        $current_admin_data->bindParam(':id', $id, PDO::PARAM_INT );
        $current_admin_data->execute();
        $current_admin = $current_admin_data->fetch();

        if (
            $current_admin['username'] === $username &&
            $current_admin['email'] === $email &&
            $current_admin['phone'] === $phone
        ) {
            return 'No changes were made to Admin ID number ' . $id . '.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check admin data failed. Error: ' . $e->getMessage());
    }
}

// Checks if the specified admin account is the master admin.
function isMasterAdmin(object $pdo, int $admin_id): bool {
    try {
        $stmt = $pdo->prepare('SELECT * FROM admin;');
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