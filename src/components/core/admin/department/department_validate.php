<?php

declare(strict_types=1);

// Validator for edit department
function editDepartmentValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $dept_name,
    int $dept_id
): string {
    if ($error = validateInputs($firstname, $lastname, $email, $phone, $dept_name)) {
        return $error;
    } elseif ($error = validateFullname($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateEmail($pdo, $email, $dept_id)) {
        return $error;
    } elseif ($error = validatePhone($pdo, $phone, $dept_id)) {
        return $error;
    } elseif ($error = validateDeptName($dept_name)) {
        return $error;
    } elseif ($error = checkIfDataChanged($pdo, $firstname, $lastname, $email, $phone, $dept_name, $dept_id)) {
        return $error;
    }
    return '';
}

// Validates the department input fields.
function validateInputs(string $firstname, string $lastname, string $email, string $phone, string $dept_name): string {
    if (empty($firstname) || empty($lastname) || empty($email) || empty($phone) || empty($dept_name)) {
        return 'All fields are required.';
    }
    return '';
}

// Validates the department user full name input fields.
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
function validateEmail(object $pdo, string $email, int $dept_id): string {
    if (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $get_query = 'SELECT * FROM department_users WHERE email = :email AND department_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $dept_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Department User ID "' . $dept_id . '" email update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate department email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the admin phone number.
function validatePhone(object $pdo, string $phone, int $dept_id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM department_users WHERE phone = :phone AND department_id != :id;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $dept_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Department User ID "' . $dept_id . '" phone number update failed: already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate department phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Validates the department's department name
function validateDeptName(string $dept_name): string {
    if (strlen($dept_name) < 2) {
        return 'Department name is too short.';
    } elseif (strlen($dept_name) > 100) {
        return 'Department name is too long.';
    }
    return '';
}

// Checks if the data of an department user with the given ID has been modified.
function checkIfDataChanged(object $pdo, string $firstname, string $lastname, string $email, string $phone, string $dept_name, int $dept_id): string {
    try {
        $get_query = 'SELECT * FROM department_users WHERE department_id = :id';
        
        $current_department_data = $pdo->prepare($get_query);
        $current_department_data->bindParam(':id', $dept_id, PDO::PARAM_INT );
        $current_department_data->execute();
        $current_department = $current_department_data->fetch();

        if ($current_department['first_name'] === $firstname &&
            $current_department['last_name'] === $lastname &&
            $current_department['email'] === $email &&
            $current_department['phone'] === $phone &&
            $current_department['phone'] === $dept_name
        ) {
            return 'No changes were made to Department account ID number "' . $dept_id . '".';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Check department user data failed. Error: ' . $e->getMessage());
    }
}