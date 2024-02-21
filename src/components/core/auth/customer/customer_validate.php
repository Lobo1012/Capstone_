<?php

declare(strict_types=1);

// Customer register validator.
function customerRegisterValidator(
    object $pdo,
    string $first_name,
    string $last_name,
    string $email, 
    string $phone, 
    string $address, 
    string $password,
    string $reenter_password
): string {
    if ($error = validateregisterInputs($first_name, $last_name, $email, $phone, $address, $password)) {
        return $error;
    } elseif ($error = validateRegisterFullname($first_name, $last_name)) {
        return $error;
    } elseif ($error = validateRegisterEmail($pdo, $email)) {
        return $error;
    } elseif ($error = validateRegisterPhone($pdo, $phone)) {
        return $error;
    } elseif ($error = validateRegisterAddress($address)) {
        return $error;
    } elseif ($error = validateRegisterPassword($password, $reenter_password)) {
        return $error;
    }
    return '';
}

// Validate register inputs.
function validateRegisterInputs(
    string $first_name,
    string $last_name,
    string $email,
    string $phone,
    string $address,
    string $password
): string {
    if (
        empty($first_name) || 
        empty($last_name) || 
        empty($email) || 
        empty($phone) || 
        empty($address) || 
        empty($password)
    ) {
        return 'All fields are required.';
    }
    return '';
}

// Validate register full name.
function validateRegisterFullname(string $first_name,string $last_name): string {
    if (strlen($first_name) < 2) {
        return 'First name is too short.';
    } elseif (strlen($first_name) > 50) {
        return 'First name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $first_name)) {
        return 'Please enter a valid first name.';
    } elseif (strlen($last_name) < 2) {
        return 'Last name is too short.';
    } elseif (strlen($last_name) > 50) {
        return 'Last name is too long.';
    } elseif (!preg_match('@^[a-zA-Z\s]+$@i', $last_name)) {
        return 'Please enter a valid last name.';
    }
    return '';
}

// Validate register email.
function validateRegisterEmail(object $pdo, string $email): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } else {
        try {
            $get_query = 'SELECT * FROM customers WHERE email = :email;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Email is already exists.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate customer email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate register phone.
function validateRegisterPhone(object $pdo, string $phone): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must have a country code or 12 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $get_query = 'SELECT * FROM customers WHERE phone = :phone;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Phone is already exists.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate customer phone failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate register address.
function validateRegisterAddress(string $address): string {
    if (strlen($address) < 2) {
        return 'Address is too short.';
    } elseif (strlen($address) > 255) {
        return 'Address is too long.';
    }
    return '';
}

// Validate register password.
function validateRegisterPassword(string $password, string $reenter_password): string {
    if ($password !== $reenter_password) {
        return 'Passwords don\'t match.';
    } elseif (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    } elseif (strlen($password) > 255) {
        return 'Password is too long.';
    } elseif (!preg_match('@[A-Z]@', $password)) {
        return 'Password must contain an uppercase letter.';
    } elseif (!preg_match('@[a-z]@', $password)) {
        return 'Password must contain a lowercase letter.';
    } elseif (!preg_match('@[^\w]@', $password)) {
        return 'Password must contain a symbol.';
    } elseif (!preg_match('@[0-9]@', $password)) {
        return 'Password must contain a number.';
    }
    return '';
}

// Customer login validator.
function customerLoginValidator(object $pdo, string $email, string $password): string {
    if ($error = validateloginInputs($email, $password)) {
        return $error;
    } elseif ($error = validateloginEmail($pdo, $email)) {
        return $error;
    } elseif ($error = validateloginPassword($pdo, $email, $password)) {
        return $error;
    } elseif ($error = customerIsVerified($pdo, $email)) {
        return $error;
    }
    return '';
}

// Validate login inputs.
function validateLoginInputs(string $email, string $password): string {
    if (empty($email) || empty($password)) {
        return 'All fields are required.';
    }
    return '';
}

// Validate login email.
function validateLoginEmail(object $pdo, string $email): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } else {
        try {
            $get_query = 'SELECT * FROM customers WHERE email = :email;';

            $stmt = $pdo->prepare($get_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                return 'Email is not found.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Validate customer email failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate login password.
function validateLoginPassword(object $pdo, string $email, string $password): string {
    try {
        $get_query = 'SELECT password FROM customers WHERE email = :email;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $hashed_password = (string)$stmt->fetchColumn();

        if (!password_verify($password, $hashed_password)) {
            return 'Incorrect password.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer password failed. Error: ' . $e->getMessage());
    }
}

// Validate verified customer.
function customerIsVerified(object $pdo, string $email): string {
    try {
        $get_query = 'SELECT is_verified FROM customers WHERE email = :email';

        $query = $pdo->prepare($get_query);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $isVerified = $query->fetchColumn();
        
        if ($isVerified === 0) {
            return 'Your email is not verified.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer verified failed. Error: ' . $e->getMessage());
    }
}

// Validate verified customer.
function customerIsNotVerified(object $pdo, string $email): string {
    try {
        $get_query = 'SELECT is_verified FROM customers WHERE email = :email';

        $query = $pdo->prepare($get_query);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $isVerified = $query->fetchColumn();
        
        if ($isVerified === 1) {
            return 'Your email is already verified.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer verified failed. Error: ' . $e->getMessage());
    }
}

// Customer OTP validator.
function customerOTPValidator(PDO $pdo, int $entered_otp): string{
    try {
        if ($entered_otp == NULL) {
            return 'OTP is NULL.';
        }

        $get_query = 'SELECT * FROM customers WHERE otp = :otp;';
    
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':otp', $entered_otp);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return 'OTP is not valid.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer OTP failed. Error: ' . $e->getMessage());
    }
}

// Customer Email validator.
function customerEmailValidator(object $pdo, string $email): string {
    if ($error = validateLoginEmail($pdo, $email)) {
        return $error;
    } elseif ($error = check_password_reset_temp($pdo, $email)) {
        return $error;
    }
    return '';
}

function verifyEmailValidator(object $pdo, string $email): string {
    if ($error = validateLoginEmail($pdo, $email)) {
        return $error;
    } elseif ($error = customerIsNotVerified($pdo, $email)) {
        return $error;
    }
    return '';
}

// Validate login email.
function check_password_reset_temp(object $pdo, string $email): string {
    try {
        $get_query = 'SELECT * FROM `password_reset_temp` WHERE email = :email;';

        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            return 'An email has already been sent to you on how to reset your password. Please Check your email.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate check_password_reset_temp failed. Error: ' . $e->getMessage());
    }
}

function customerResetValidator(object $pdo, string $otp, string $email, string $curDate): string {
    try {
        // Check if the OTP and email exist in the password_reset_temp table
        $check_query = "SELECT * FROM `password_reset_temp` WHERE `otp` = :otp AND `email` = :email";

        $stmt = $pdo->prepare($check_query);
        $stmt->bindParam(':otp', $otp, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            return 'The link is invalid/expired.';
        }

        // Fetch the expiration date (expDate) from the retrieved record
        $row = $stmt->fetch();
        $expDate = $row['expDate'];

        // Check if the current date is less than or equal to the expiration date
        if (strtotime($curDate) > strtotime($expDate)) {
            return 'The link is expired.';
        }

        // If all conditions are met, return an empty string indicating the OTP and email are valid
        return '';
    } catch (Exception $e) {
        throw new Exception('Customer reset validation failed. Error: ' . $e->getMessage());
    }
}