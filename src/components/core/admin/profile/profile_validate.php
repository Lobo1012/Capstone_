<?php

declare(strict_types=1);

// Validates the admin profile information.
function adminProfileValidator(
    object $pdo, 
    string $first_name, 
    string $middle_initial, 
    string $last_name, 
    string $username, 
    string $email, 
    string $phone, 
    array $photo, 
    int $id
): string {
    if ($error = validateAdminNoChanges($pdo, $first_name, $middle_initial, $last_name, $username, $email, $phone, $photo, $id)) {
        return $error;
    } elseif ($error = validateAdminFullName($first_name, $middle_initial, $last_name)) {
        return $error;
    } elseif ($error = validateUsername($username)) {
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

// Validates the customer profile information.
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
    if ($error = validateCustomerNoChanges($pdo, $firstname, $lastname, $email, $phone, $address, $photo, $id)) {
        return $error;
    } elseif ($error = validateFullName($firstname, $lastname)) {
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

// Validates the department profile information.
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
    if ($error = validateDepartmentNoChanges($pdo, $firstname, $lastname, $email, $phone, $department, $photo, $id)) {
        return $error;
    } elseif ($error = validateFullName($firstname, $lastname)) {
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

// Validates the office profile information.
function officeProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $office,
    array $photo,
    int $id
): string {
    if ($error = validateOfficeNoChanges($pdo, $firstname, $lastname, $email, $phone, $office, $photo, $id)) {
        return $error;
    } elseif ($error = validateFullName($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateOfficeEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateOfficePhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validateofficeName($office)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

// Validates the cashier profile information.
function cashierProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    if ($error = validateCashierNoChanges($pdo, $firstname, $lastname, $email, $phone, $photo, $id)) {
        return $error;
    } elseif ($error = validateFullName($firstname, $lastname)) {
        return $error;
    } elseif ($error = validateCashierEmail($pdo, $email, $id)) {
        return $error;
    } elseif ($error = validateCashierPhone($pdo, $phone, $id)) {
        return $error;
    } elseif ($error = validatePhoto($photo)) {
        return $error;
    }
    return '';
}

// Validates a username.
function validateUsername(string $username): string {
    if (strlen($username) < 2) {
        return 'Username is too short.';
    } elseif (strlen($username) > 50) {
        return 'Username is too long.';
    }
    return '';
}

// Validate register full name
function validateAdminFullName(string $first_name, string $middle_initial, string $last_name): string {
    if (strlen($first_name) < 2) {
        return 'First name is too short.';
    } elseif (strlen($first_name) > 100) {
        return 'First name is too long.';
    } elseif (strlen($middle_initial) <= 0) {
        return 'Middle initial is too short.';
    } elseif (strlen($middle_initial) > 10) {
        return 'Middle initial is too long.';
    } elseif (strlen($last_name) < 2) {
        return 'Last name is too short.';
    } elseif (strlen($last_name) > 100) {
        return 'Last name is too long.';
    }
    return '';
}

// Validate the full name input.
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

// Validate the Admin email address input.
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
                return 'Email is already in use by another admin.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Admin email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Customer email address input.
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
                return 'Email is already in use by another user.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Customer email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Department email address input.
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
                return 'Email is already in use by another department.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Department email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the office email address input.
function validateOfficeEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM office_users WHERE email = :email AND office_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Email is already in use by another office.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Office email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Cashier email address input.
function validateCashierEmail(object $pdo, string $email, int $id): string {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email.';
    } elseif (strpos($email, 'evsu.edu.ph') === false) {
        return 'Use EVSU email only.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM cashiers WHERE email = :email AND cashier_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Email is already in use by another cashier.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Cashier email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Admin phone input.
function validateAdminPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must be 12 digits.';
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
            throw new Exception('Admin phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Customer phone input.
function validateCustomerPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must be 12 digits.';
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
            throw new Exception('Customer phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Department phone input.
function validateDepartmentPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must be 12 digits.';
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
            throw new Exception('Department phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the office phone input.
function validateOfficePhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM office_users WHERE phone = :phone AND office_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed phone is already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Office phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Cashier phone input.
function validateCashierPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 12) {
        return 'Phone number must be 12 digits.';
    } elseif (!preg_match('@^\d+$@', $phone)) {
        return 'Phone number can only contain digits.';
    } else {
        try {
            $fetch_query = 'SELECT * FROM cashiers WHERE phone = :phone AND cashier_id != :id;';

            $stmt = $pdo->prepare($fetch_query);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return 'Update failed phone is already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Cashier phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the address input.
function validateAddress(string $address): string {
    if (!preg_match('/^[a-zA-Z0-9\s\,\-]+$/', $address)) {
        return 'Address is invalid.';
    }
    return '';
}

// Validate the address input.
function validateDepartmentName(string $department): string {    
    if (strlen($department) < 2) {
        return 'Department is too short.';
    } elseif (strlen($department) > 250) {
        return 'Department is too long.';
    }
    return '';
}

// Validates a photo.
function validatePhoto(array $photo): string {
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    $imageType = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));

    if (empty($photo['tmp_name'])) {
        return '';
    } elseif (!in_array($imageType, $allowedTypes)) {
        return 'Invalid image type. Allowed: jpg, jpeg, png, gif.';
    } elseif ($photo['size'] > $maxSize) {
        return 'Image is too large. Maximum 5MB.';
    }
    return '';
}

// Validate admin profile input changes.
function validateAdminNoChanges(
    object $pdo, 
    string $first_name, 
    string $middle_initial, 
    string $last_name,
    string $username, 
    string $email, 
    string $phone, 
    array $photo, 
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM admin WHERE admin_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $admin = $stmt->fetch();

        if (
            $admin['first_name'] === $first_name &&
            $admin['middle_initial'] === $middle_initial &&
            $admin['last_name'] === $last_name &&
            $admin['username'] === $username &&
            $admin['email'] === $email &&
            $admin['phone'] === $phone &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate admin data changes failed. Error: ' . $e->getMessage());
    }
}

// Validate customer profile input changes.
function validateCustomerNoChanges(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $address,
    array $photo,
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM customers WHERE customer_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $customer = $stmt->fetch();

        if (
            $customer['first_name'] === $firstname &&
            $customer['last_name'] === $lastname &&
            $customer['email'] === $email &&
            $customer['phone'] === $phone &&
            $customer['address'] === $address &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate customer data changes failed. Error: ' . $e->getMessage());
    }
}

// Validate department profile input changes.
function validateDepartmentNoChanges(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $department,
    array $photo,
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM department_users WHERE department_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $dept_user = $stmt->fetch();

        if (
            $dept_user['first_name'] === $firstname &&
            $dept_user['last_name'] === $lastname &&
            $dept_user['email'] === $email &&
            $dept_user['phone'] === $phone &&
            $dept_user['department_name'] === $department &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate department data changes failed. Error: ' . $e->getMessage());
    }
}

// Validate office profile input changes.
function validateOfficeNoChanges(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $office,
    array $photo,
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM office_users WHERE office_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $dept_user = $stmt->fetch();

        if (
            $dept_user['first_name'] === $firstname &&
            $dept_user['last_name'] === $lastname &&
            $dept_user['email'] === $email &&
            $dept_user['phone'] === $phone &&
            $dept_user['office_name'] === $office &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate office data changes failed. Error: ' . $e->getMessage());
    }
}

// Validate cashier profile input changes.
function validateCashierNoChanges(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM cashiers WHERE cashier_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $cashier = $stmt->fetch();

        if (
            $cashier['first_name'] === $firstname &&
            $cashier['last_name'] === $lastname &&
            $cashier['email'] === $email &&
            $cashier['phone'] === $phone &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate cashier data changes failed. Error: ' . $e->getMessage());
    }
}