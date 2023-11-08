<?php

declare(strict_types=1);

/**
 * Updates the admin profile in the database and uploads the profile photo, if provided.
 *
 * @param object $pdo A PDO object.
 * @param string $username The admin's username.
 * @param string $email The admin's email address.
 * @param string $phone The admin's phone number.
 * @param array $photo The profile photo, if provided.
 * @param int $id The admin's ID.
 * @return bool True if the update was successful, false otherwise.
 */
function adminProfileUpdate(
    object $pdo,
    string $username,
    string $email,
    string $phone,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the admin's information
        $update_query = <<<'SQL'
            UPDATE admin
            SET username = :username, email = :email, phone = :phone
            WHERE admin_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/admin';
            $admin_folder = $upload_folder . '/' . $id;

            if (!file_exists($admin_folder)) {
                mkdir($admin_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $admin_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the admin's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE admin
                    SET photo = :photo
                    WHERE admin_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update admin profile query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update a customer's profile information in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param string $firstname The customer's first name.
 * @param string $lastname The customer's last name.
 * @param string $email The customer's email address.
 * @param string $phone The customer's phone number.
 * @param string $address The customer's address.
 * @param array $photo An optional array containing uploaded photo information.
 * @param int $id The customer's unique identifier.
 *
 * @return bool Returns true if the update is successful, false otherwise.
 *
 * @throws Exception If an error occurs during the update process.
 */
function customerProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone, 
    string $address,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the admin's information
        $update_query = <<<'SQL'
            UPDATE customers
            SET first_name = :firstname, last_name = :lastname, email = :email, phone = :phone, address = :address
            WHERE customer_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/customer';
            $customer_folder = $upload_folder . '/' . $id;

            if (!file_exists($customer_folder)) {
                mkdir($customer_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $customer_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the customer's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE customers
                    SET photo = :photo
                    WHERE customer_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update customer profile query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update a department's profile information in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param string $firstname The customer's first name.
 * @param string $lastname The customer's last name.
 * @param string $email The customer's email address.
 * @param string $phone The customer's phone number.
 * @param string $department The department's department name.
 * @param array $photo An optional array containing uploaded photo information.
 * @param int $id The department's unique identifier.
 *
 * @return bool Returns true if the update is successful, false otherwise.
 *
 * @throws Exception If an error occurs during the update process.
 */
function departmentProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone,
    string $department,
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the department's information
        $update_query = <<<'SQL'
            UPDATE department_users
            SET first_name = :firstname, last_name = :lastname, email = :email, phone = :phone, department_name = :department
            WHERE department_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':department', $department, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/department';
            $department_folder = $upload_folder . '/' . $id;

            if (!file_exists($department_folder)) {
                mkdir($department_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $department_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the department's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE department_users
                    SET photo = :photo
                    WHERE department_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update department profile query failed. Error: ' . $e->getMessage());
    }
}

/**
 * Update a approver's profile information in the database.
 *
 * @param PDO $pdo The PDO database connection.
 * @param string $firstname The customer's first name.
 * @param string $lastname The customer's last name.
 * @param string $email The customer's email address.
 * @param string $phone The customer's phone number.
 * @param array $photo An optional array containing uploaded photo information.
 * @param int $id The approver's unique identifier.
 *
 * @return bool Returns true if the update is successful, false otherwise.
 *
 * @throws Exception If an error occurs during the update process.
 */
function approverProfileUpdate(
    object $pdo,
    string $firstname,
    string $lastname,
    string $email,
    string $phone, 
    array $photo,
    int $id
): bool {
    try {
        $pdo->beginTransaction();

        // Update the approver's information
        $update_query = <<<'SQL'
            UPDATE approvers
            SET first_name = :firstname, last_name = :lastname, email = :email, phone = :phone
            WHERE approver_id = :id;
        SQL;

        $stmt = $pdo->prepare($update_query);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if the photo was uploaded successfully
        if (!empty($photo['tmp_name']) && is_uploaded_file($photo['tmp_name'])) {
            $upload_folder = '../../../../uploads/approver';
            $approver_folder = $upload_folder . '/' . $id;

            if (!file_exists($approver_folder)) {
                mkdir($approver_folder, 0755, true);
            }

            $file_extension = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $unique_name = uniqid() . '.' . $file_extension;
            $image_path = $approver_folder . '/' . $unique_name;

            if (move_uploaded_file($photo['tmp_name'], $image_path)) {
                // Update the approver's photo file name in the database
                $update_photo_query = <<<'SQL'
                    UPDATE approvers
                    SET photo = :photo
                    WHERE approver_id = :id;
                SQL;

                $stmt = $pdo->prepare($update_photo_query);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->bindValue(':photo', $unique_name, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $pdo->rollBack();
                return false; // Photo upload failed
            }
        }

        $pdo->commit();
        return true; // Successful update
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Update approver profile query failed. Error: ' . $e->getMessage());
    }
}

// Admin fetch data.
function fetchAdminData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM admin;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch admin data failed. Error: ' . $e->getMessage());
    }
}

// Customer fetch data.
function fetchCustomerData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM customers;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch customer data failed. Error: ' . $e->getMessage());
    }
}

// Department fetch data.
function fetchDepartmentData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM department_users;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch department data failed. Error: ' . $e->getMessage());
    }
}

// Approver fetch data.
function fetchApproverData(object $pdo): array {
    try {
        $get_query = 'SELECT * FROM approvers;';

        $stmt = $pdo->prepare($get_query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    } catch (Exception $e) {
        throw new Exception('Fetch approver data failed. Error: ' . $e->getMessage());
    }
}