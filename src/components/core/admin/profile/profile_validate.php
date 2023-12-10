<?php

declare(strict_types=1);

// Validates the admin profile information.
function adminProfileValidator(
    object $pdo,
    string $username,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    if ($error = validateAdminNoChanges($pdo, $username, $email, $phone, $photo, $id)) {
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

// Validates the approver profile information.
function approverProfileValidator(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    if ($error = validateApproverNoChanges($pdo, $firstname, $lastname, $email, $phone, $photo, $id)) {
        return $error;
    } elseif ($error = validateFullName($firstname, $lastname)) {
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
                return 'Update failed email already in use.';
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
                return 'Update failed email already in use.';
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
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Department email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Approver email address input.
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
            throw new Exception('Approver email validate failed. Error: ' . $e->getMessage());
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
                return 'Update failed email already in use.';
            }
            return '';
        } catch (Exception $e) {
            throw new Exception('Cashier email validate failed. Error: ' . $e->getMessage());
        }
    }
}

// Validate the Admin phone input.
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
            throw new Exception('Admin phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Customer phone input.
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
            throw new Exception('Customer phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Department phone input.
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
            throw new Exception('Department phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Approver phone input.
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
            throw new Exception('Approver phone validate failed. Error: ' . $e->getMessage());
        }
    }
    return '';
}

// Validate the Cashier phone input.
function validateCashierPhone(object $pdo, string $phone, int $id): string {
    if (strlen(preg_replace('@\D@', '', $phone)) != 11) {
        return 'Phone number must be 11 digits.';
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

// Validate approver profile input changes.
function validateApproverNoChanges(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    array $photo,
    int $id
): string {
    try {
        $get_query = 'SELECT * FROM approvers WHERE approver_id = :id;';
        
        $stmt = $pdo->prepare($get_query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT );
        $stmt->execute();
        $approver = $stmt->fetch();

        if (
            $approver['first_name'] === $firstname &&
            $approver['last_name'] === $lastname &&
            $approver['email'] === $email &&
            $approver['phone'] === $phone &&
            empty($photo['name'])
        ) {
            return 'No changes were made.';
        }
        return '';
    } catch (Exception $e) {
        throw new Exception('Validate approver data changes failed. Error: ' . $e->getMessage());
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