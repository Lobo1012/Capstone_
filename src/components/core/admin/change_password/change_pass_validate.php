<?php

declare(strict_types=1);

// Admin password validator.
function adminPasswordValidator(object $pdo, string $current_pass, string $new_pass, string $retype_new_pass, int $id): string {
    if ($error = validateEmptyInputs($current_pass, $new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validateAdminPassword($pdo, $current_pass, $id)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Customer password validator.
function customerPasswordValidator(object $pdo, string $current_pass, string $new_pass, string $retype_new_pass, int $id): string {
    if ($error = validateEmptyInputs($current_pass, $new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validateCustomerPassword($pdo, $current_pass, $id)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}
// Department password validator.
function departmentPasswordValidator(object $pdo, string $current_pass, string $new_pass, string $retype_new_pass, int $id): string {
    if ($error = validateEmptyInputs($current_pass, $new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validateDepartmentPassword($pdo, $current_pass, $id)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}
// Approver password validator.
function approverPasswordValidator(object $pdo, string $current_pass, string $new_pass, string $retype_new_pass, int $id): string {
    if ($error = validateEmptyInputs($current_pass, $new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validateApproverPassword($pdo, $current_pass, $id)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Admin reset password validator.
function adminResetPasswordValidator(object $pdo, string $new_pass, string $retype_new_pass, string $email): string {
    if ($error = validateResetEmptyInputs($new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Customer reset password validator.
function customerResetPasswordValidator(object $pdo, string $new_pass, string $retype_new_pass, string $email): string {
    if ($error = validateResetEmptyInputs($new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Department reset password validator.
function departmentResetPasswordValidator(object $pdo, string $new_pass, string $retype_new_pass, string $email): string {
    if ($error = validateResetEmptyInputs($new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Approver reset password validator.
function approverResetPasswordValidator(object $pdo, string $new_pass, string $retype_new_pass, string $email): string {
    if ($error = validateResetEmptyInputs($new_pass, $retype_new_pass)) {
        return $error;
    } elseif ($error = validatePasswordStrength($new_pass)) {
        return $error;
    } elseif ($error = validateMatchPassword($new_pass, $retype_new_pass)) {
        return $error;
    }
    return '';
}

// Validate empty inputs.
function validateEmptyInputs(string $current_pass, string $new_pass, string $retype_new_pass): string {
    if (empty($current_pass) || empty($new_pass) || empty($retype_new_pass)) {
        return 'All fields are required.';
    }
    return '';
}
function validateResetEmptyInputs(string $new_pass, string $retype_new_pass): string {
    if (empty($new_pass) || empty($retype_new_pass)) {
        return 'All fields are required.';
    }
    return '';
}

// Validate current admin password.
function validateAdminPassword(object $pdo, string $current_pass, int $id): string {
    try {
        $get_query = 'SELECT password FROM admin WHERE admin_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify( $current_pass, $hashed_password)) {
            return 'Current password is incorrect.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate admin password failed. Error: ' . $e->getMessage());
    }
}

// Validate current customer password.
function validateCustomerPassword(object $pdo, string $current_pass, int $id): string {
    try {
        $get_query = 'SELECT password FROM customers WHERE customer_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify( $current_pass, $hashed_password)) {
            return 'Current password is incorrect.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer password failed. Error: ' . $e->getMessage());
    }
}

// Validate current department password.
function validateDepartmentPassword(object $pdo, string $current_pass, int $id): string {
    try {
        $get_query = 'SELECT password FROM department_users WHERE department_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify( $current_pass, $hashed_password)) {
            return 'Current password is incorrect.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department password failed. Error: ' . $e->getMessage());
    }
}

// Validate current department password.
function validateApproverPassword(object $pdo, string $current_pass, int $id): string {
    try {
        $get_query = 'SELECT password FROM approvers WHERE approver_id = :id;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify( $current_pass, $hashed_password)) {
            return 'Current password is incorrect.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate approver password failed. Error: ' . $e->getMessage());
    }
}

// Validate password strength
function validatePasswordStrength(string $new_pass): string {
    if (strlen($new_pass) < 8) {
        return 'Password must be at least 8 characters long.';
    } elseif (strlen($new_pass) > 255) {
        return 'Password is too long.';
    } elseif (!preg_match('@[A-Z]@', $new_pass)) {
        return 'Password must contain an uppercase letter.';
    } elseif (!preg_match('@[a-z]@', $new_pass)) {
        return 'Password must contain a lowercase letter.';
    } elseif (!preg_match('@[^\w]@', $new_pass)) {
        return 'Password must contain a symbol.';
    } elseif (!preg_match('@[0-9]@', $new_pass)) {
        return 'Password must contain a number.';
    }
    return '';
}

// Validate match new password.
function validateMatchPassword(string $new_pass, string $retype_new_pass): string {
    if ($new_pass !== $retype_new_pass) {
        return 'New password does not match.';
    }
    return '';
}